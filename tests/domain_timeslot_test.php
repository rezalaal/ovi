<?php

use Booking\Domain\TimeSlot;

test("test can create start of timeslot with from() method", function() {
    $slot = TimeSlot::from('10:00', '10:30');
    assert_same('10:00', $slot->start(), "start time slot");
});

test("test can create end of timeslot with from() method", function() {
    $slot = TimeSlot::from('10:00', '10:30');
    // assert_same('10:00', $slot->end(), "end time slot");
    assert_same('10:30', $slot->end(), "end time slot");
});

test("test format of time slot", function () {
    $slot = TimeSlot::from('10:00', '10:30');
    assert_same('10:00-10:30', $slot->format(), "time slot correct format");
});

test("test get duration of time slot time slot per minute", function () {
    $slot = TimeSlot::from('10:00', '10:30');
    assert_same(30, $slot->durationMinutes(), "get duration of time slot per minute");
});

test("test if start or end regex not valid", function () {
    assert_throws(fn() => TimeSlot::from('ali', '10:30'), InvalidArgumentException::class, "Invalid start time regex");
    assert_throws(fn() => TimeSlot::from('10:00', 'ali'), InvalidArgumentException::class, "Invalid start time regex");
});

test("test invalid from arguments rules", function () {
    assert_throws(fn() => TimeSlot::from('10:30', '10:00'), InvalidArgumentException::class, "Invalid start time regex");
    assert_throws(fn() => TimeSlot::from('10:00', '10:00'), InvalidArgumentException::class, "Invalid start time regex");
    assert_throws(fn() => TimeSlot::from('25:00', '26:30'), InvalidArgumentException::class, "Invalid start time regex");
    assert_throws(fn() => TimeSlot::from('10:60', '11:00'), InvalidArgumentException::class, "Invalid start time regex");
});
