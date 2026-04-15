<?php

use App\Support\ReservationSqlHelper;

describe('ReservationSqlHelper', function () {
    it('returns correct day of week expression for all drivers', function (string $driver, string $expected) {
        expect(ReservationSqlHelper::getDayOfWeekExpression($driver))->toBe($expected);
    })->with([
        ['mysql', 'DAYOFWEEK(start_time) - 1'],
        ['pgsql', 'EXTRACT(DOW FROM start_time)'],
        ['sqlite', "strftime('%w', start_time)"],
    ]);

    it('returns correct time format expression for all drivers', function (string $driver, string $expected) {
        expect(ReservationSqlHelper::getTimeFormatExpression('start_time', $driver))->toBe($expected);
    })->with([
        ['mysql', "DATE_FORMAT(start_time, '%H:%i')"],
        ['pgsql', "to_char(start_time, 'HH24:MI')"],
        ['sqlite', "strftime('%H:%M', start_time)"],
    ]);

    it('throws exception for unsupported driver in day of week', function () {
        ReservationSqlHelper::getDayOfWeekExpression('oracle');
    })->throws(InvalidArgumentException::class);

    it('throws exception for unsupported driver in time format', function () {
        ReservationSqlHelper::getTimeFormatExpression('start_time', 'oracle');
    })->throws(InvalidArgumentException::class);
});
