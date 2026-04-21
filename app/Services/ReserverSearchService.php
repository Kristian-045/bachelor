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
        if (!$user) {
            $types = ['Group' => Group::class];
        } else {
            $canManageGlobal = $user->canPerform('manage', $globalAction);
            $canViewUser = $user->canPerform('view', 'user') || $user->canPerform('manage', 'user');
            $canViewGuest = $user->canPerform('view', 'guest') || $user->canPerform('manage', 'guest');
            
            $types = ['Group' => Group::class];

            if ($globalAction !== 'reservation_template') {
                if ($canViewUser) {
                    $types['User'] = User::class;
                }
                if ($canViewGuest || $canManageGlobal) {
                    $types['Guest'] = Guest::class;
                }
            } elseif ($canManageGlobal) {
                // Templates only for groups, OR users if they can manage templates globally
                $types['User'] = User::class;
            }
        }

        foreach ($types as $short => $class) {
            // Selected IDs are in "Type:ID" format (e.g., "User:1")
            $typeSelectedIds = $selectedIds
                ->filter(fn($id) => is_string($id) && str_contains($id, ':'))
                ->filter(function($id) use ($class, $short) {
                    [$selectedType, $selectedId] = explode(':', $id, 2);
                    return $selectedType === $short || $selectedType === $class;
                })
                ->map(fn($id) => explode(':', $id)[1])
                ->filter(fn($id) => !empty($id))
                ->toArray();

            $query = $class::query()->where(function ($q) use ($value, $short) {
                $q->where('name', 'like', "%$value%");
                if ($short === 'User' || $short === 'Guest') {
                    $q->orWhere('email', 'like', "%$value%");
                }
            });

            // Apply privacy/permission filters
            if (!$user) {
                $query->where('is_public', true);
            } else {
                $canManageGlobal = $user->canPerform('manage', $globalAction);
                
                if ($short === 'User' && !$canManageGlobal) {
                    $query->where('users.id', $user->id);
                }

                if ($short === 'Group' && !$canManageGlobal) {
                    $query->where(function ($q) use ($user, $permissions, $showPublic) {
                        $q->whereHas('roles', function ($rq) use ($user, $permissions) {
                            $rq->whereHas('users', fn($uq) => $uq->where('users.id', $user->id));
                            if (!empty($permissions)) {
                                $rq->whereHas('permissions', fn($pq) => $pq->whereIn('code', $permissions));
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
            if (!empty($typeSelectedIds)) {
                $selectedItemsQuery = $class::withTrashed()->whereIn('id', $typeSelectedIds);
                
                // Apply same logic for selected items to ensure privacy
                if (!$user) {
                    $selectedItemsQuery->where('is_public', true);
                } else {
                    $canManageGlobal = $user->canPerform('manage', $globalAction);
                    if ($short === 'User' && !$canManageGlobal) {
                        $selectedItemsQuery->where('users.id', $user->id);
                    }
                    if ($short === 'Group' && !$canManageGlobal) {
                        $selectedItemsQuery->where(function($q) use ($user, $permissions, $showPublic) {
                            $q->whereHas('roles', function($rq) use ($user, $permissions) {
                                $rq->whereHas('users', fn($uq) => $uq->where('users.id', $user->id));
                                if (!empty($permissions)) {
                                    $rq->whereHas('permissions', fn($pq) => $pq->whereIn('code', $permissions));
                                }
                            });
                            if ($showPublic) {
                                $q->orWhere('is_public', true);
                            }
                        });
                    }
                }
                
                $results = $results->merge($selectedItemsQuery->get()->map(fn($i) => $this->formatResult($i, $short)));
            }

            $results = $results->merge($query->get()->map(fn($i) => $this->formatResult($i, $short)));
        }

        return $results->unique('id')->values();
    }

    private function formatResult($item, string $typeLabel): array
    {
        return [
            'id' => "$typeLabel:{$item->id}",
            'name' => $item->name,
            'email' => $typeLabel !== 'Group' ? $item->email : null,
            'type' => __($typeLabel),
            'icon' => $this->getIcon($typeLabel)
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
