<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Data\ReservationType;
use App\Http\Requests\ReservationTemplateRequest;
use App\Models\Group;
use App\Models\ReservationTemplate;
use App\Models\User;
use Arr;
use Gate;

class ReservationTemplateService extends BaseService
{
    public function store(array $data): ActionResult
    {
        if (Gate::denies('store', [ReservationTemplate::class, $data])) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        $request = new ReservationTemplateRequest;
        $data = self::validateWithRequest($data, $request);
        $data['created_by'] = auth()->id();

        self::validateAfterWithRequest($data, $request);

        return self::tryTransactionalAction(
            static function () use ($data) {
                $templateData = $data;
                unset($templateData['type_data']);
                $template = ReservationTemplate::create($templateData);
                $type = ReservationType::from($data['type']);
                $type->service()?->store($template, $data['type_data'] ?? []);

                return $template;
            },
            __('toast.reservation_template_created_successfully'),
            __('toast.failed_to_create_reservation_template')
        );
    }

    public function update(ReservationTemplate $template, array $data): ActionResult
    {
        if (Gate::denies('update', [ReservationTemplate::class, $data, $template])) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        $request = (new ReservationTemplateRequest);
        $request->setUpdatingId($template->id);
        $data = self::validateWithRequest($data, $request);
        self::validateAfterWithRequest($data, $request);
        $data = Arr::only($data, ['title', 'until_date', 'from_date', 'days_of_week']);

        return self::tryTransactionalAction(
            static function () use ($data, $template) {
                $template->update($data);

                return $template;
            },
            __('toast.reservation_template_updated_successfully'),
            __('toast.failed_to_update_reservation_template')
        );
    }

    public function destroy(ReservationTemplate $template): ActionResult
    {
        if (Gate::denies('delete', [ReservationTemplate::class, $template])) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        return self::tryTransactionalAction(
            static function () use ($template) {
                $template->delete();
                return null;
            },
            __('toast.reservation_template_deleted_successfully'),
            __('toast.failed_to_delete_reservation_template')
        );
    }

    public function destroyWithReservations(ReservationTemplate $template): ActionResult
    {
        if (Gate::denies('delete', [ReservationTemplate::class, $template])) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        return self::tryTransactionalAction(
            static function () use ($template) {
                $template->reservations()->where('start_time', '>', now())->delete();
                $template->delete();
            },
            __('toast.reservation_template_deleted_successfully'),
            __('toast.failed_to_delete_reservation_template')
        );
    }

    public function getReserverOptions(): array
    {
        if (! auth()->check()) {
            return [];
        }

        $user = auth()->user();
        $reservers = [];
        $can_manage_global = $user->canPerform('manage', 'reservation_template');
        if ($can_manage_global) {
            $reservers[] = [
                'id' => $user->id.':'.User::class,
                'name' => __('You').' - '.$user->name,
            ];
        }

        $groups = $can_manage_global
            ? app(GroupService::class)->getAll()
            : app(GroupService::class)->getGroupsByIds($user->getGroupsWithPermission('manage_reservation_template_group'));

        $groupOptions = $groups->map(fn ($group) => [
            'id' => $group->id.':'.Group::class,
            'name' => __('Group').' - '.$group->name,
        ])->toArray();

        return array_merge($reservers, $groupOptions);
    }
}
