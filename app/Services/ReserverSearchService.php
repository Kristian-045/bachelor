<?php

namespace App\Services;

use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Support\Collection;

class ReserverSearchService extends BaseService
{
    /**
     * Search for reservers (Users, Groups, Guests) based on user permissions.
     */
    public function search(
        ?User $user,
        string $value = '',
        array $permissions = [],
        string $globalAction = 'reservation',
        bool $showPublic = false,
        array $selectedIds = []
    ): Collection {
        $results = collect();
        $selectedIds = collect($selectedIds);

        // Define types to search
        if (! $user) {
            $types = ['Group' => Group::class];
        } else {
            $canManageGlobal = $user->canPerform('manage', $globalAction);
            $canViewGuest = $user->canPerform('view', 'guest') || $user->canPerform('manage', 'guest');

            $types = [];

            if ($globalAction !== 'reservation_template' || $canManageGlobal) {
                $types['User'] = User::class;
            }

            if ($globalAction !== 'reservation_template' && ($canViewGuest || $canManageGlobal)) {
                $types['Guest'] = Guest::class;
            }

            $types['Group'] = Group::class;
        }

        foreach ($types as $short => $class) {
            // Selected IDs are in "Type:ID" format (e.g., "User:1")
            $typeSelectedIds = $selectedIds
                ->filter(fn ($id) => is_string($id) && str_contains($id, ':'))
                ->filter(function ($id) use ($class, $short) {
                    [$selectedType, $selectedId] = explode(':', $id, 2);

                    return $selectedType === $short || $selectedType === $class;
                })
                ->map(fn ($id) => explode(':', $id)[1])
                ->filter(fn ($id) => ! empty($id))
                ->toArray();

            $query = $class::query()->where(function ($q) use ($value, $short) {
                $q->where('name', 'like', "%$value%");
                if ($short === 'User' || $short === 'Guest') {
                    $q->orWhere('email', 'like', "%$value%");
                }
            });

            // Apply privacy/permission filters
            if (! $user) {
                $query->where('is_public', true);
            } else {
                $canManageGlobal = $user->canPerform('manage', $globalAction);

                if ($short === 'User' && ! $canManageGlobal && ! $user->canPerform('view', 'user')) {
                    $query->where('users.id', $user->id);
                }

                if ($short === 'Group' && ! $canManageGlobal) {
                    $query->where(function ($q) use ($user, $permissions, $showPublic) {
                        $q->whereHas('roles', function ($rq) use ($user, $permissions) {
                            $rq->whereHas('users', fn ($uq) => $uq->where('users.id', $user->id));
                            if (! empty($permissions)) {
                                $rq->whereHas('permissions', fn ($pq) => $pq->whereIn('code', $permissions));
                            }
                        });

                        if ($showPublic) {
                            $q->orWhere('is_public', true);
                        }
                    });
                }
            }

            $query->take(5);

            // Fetch selected items if they exist but aren't in search results
            if (! empty($typeSelectedIds)) {
                $selectedItemsQuery = $class::withTrashed()->whereIn('id', $typeSelectedIds);

                // Apply same logic for selected items to ensure privacy
                if (! $user) {
                    $selectedItemsQuery->where('is_public', true);
                } else {
                    $canManageGlobal = $user->canPerform('manage', $globalAction);
                    if ($short === 'User' && ! $canManageGlobal && ! $user->canPerform('view', 'user')) {
                        $selectedItemsQuery->where('users.id', $user->id);
                    }
                    if ($short === 'Group' && ! $canManageGlobal) {
                        $selectedItemsQuery->where(function ($q) use ($user, $permissions, $showPublic) {
                            $q->whereHas('roles', function ($rq) use ($user, $permissions) {
                                $rq->whereHas('users', fn ($uq) => $uq->where('users.id', $user->id));
                                if (! empty($permissions)) {
                                    $rq->whereHas('permissions', fn ($pq) => $pq->whereIn('code', $permissions));
                                }
                            });
                            if ($showPublic) {
                                $q->orWhere('is_public', true);
                            }
                        });
                    }
                }

                $results = $results->merge($selectedItemsQuery->get()->map(fn ($i) => $this->formatResult($i, $short)));
            }

            $results = $results->merge($query->get()->map(fn ($i) => $this->formatResult($i, $short)));
        }

        $uniqueResults = $results->unique('id')->values();

        if ($user) {
            $userKey = "User:{$user->id}";

            return $uniqueResults->sortBy(function ($item) use ($userKey) {
                if ($item['id'] === $userKey) {
                    return 1;
                }

                $typePrefix = explode(':', $item['id'])[0];

                return match ($typePrefix) {
                    'Group' => 2,
                    'User' => 3,
                    'Guest' => 4,
                    default => 5,
                };
            })->values();
        }

        return $uniqueResults;
    }

    private function formatResult($item, string $typeLabel): array
    {
        return [
            'id' => "$typeLabel:{$item->id}",
            'name' => $item->name,
            'email' => $typeLabel !== 'Group' ? $item->email : null,
            'type' => __($typeLabel),
            'icon' => $this->getIcon($typeLabel),
        ];
    }

    private function getIcon(string $typeLabel): string
    {
        return match ($typeLabel) {
            'User' => 'o-user',
            'Group' => 'o-user-group',
            'Guest' => 'o-user-plus',
            default => 'o-user'
        };
    }
}
