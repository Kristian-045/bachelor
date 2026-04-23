<?php

namespace App\Services;

class TimeService
{
    public static function getTimeOptions(): array
    {
        $data = [];
        $config_start_time = config('reservation.start_time_hour');
        $config_end_time = config('reservation.end_time_hour');

        for ($i = $config_start_time; $i < $config_end_time; $i++) {
            $data[] = ['id' => sprintf('%02d:00', $i)];
            $data[] = ['id' => sprintf('%02d:30', $i)];
        }
        $data[] = ['id' => sprintf('%02d:00', $config_end_time)];

        return $data;
    }

    public static function getMinutesOptions(): array
    {
        $data = [];
        $data[] = ['id' => 30, 'name' => '00:30'];
        for ($i = 1; $i < 12; $i++) {
            $data[] = ['id' => $i * 60, 'name' => sprintf('%02d:00', $i)];
            $data[] = ['id' => $i * 60 + 30, 'name' => sprintf('%02d:30', $i)];
        }

        return $data;
    }
}
