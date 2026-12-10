<?php

namespace Booking\Domain;
use InvalidArgumentException;

class TimeSlot
{
    public function __construct(
        private readonly string $start ,
        private readonly string $end){}

    // public static function from (string $start , string $end):self
    // {

    //     $pattern = '/^(?:[01]\d|2[0-3]):[0-5]\d$/';

    //     if (!preg_match($pattern, $start)) {
    //         throw new InvalidArgumentException('Invalid start time');
    //     }

    //     if (!preg_match($pattern, $end)) {
    //         throw new InvalidArgumentException('Invalid end time');
    //     }

        
    //     if($start >= $end)
    //     {
    //         throw new InvalidArgumentException("invalid time slot");

        
    //     }
        
    //     return new self ($start , $end); 

    // }

       
public static function from(string $start, string $end): self
{
    $pattern = '/^(?:[0-9]|[01][0-9]|2[0-3]):[0-5][0-9]$/';

    if (!preg_match($pattern, $start)) {
        throw new InvalidArgumentException('Invalid start time');
    }

    if (!preg_match($pattern, $end)) {
        throw new InvalidArgumentException('Invalid end time');
    }

    // Normalize time format
    $start = self::normalizeTime($start);
    $end = self::normalizeTime($end);

    if ($start >= $end) {
        throw new InvalidArgumentException('Invalid time slot');
    }

    return new self($start, $end);
}

private static function normalizeTime(string $time): string
{
    [$hours, $minutes] = explode(':', $time);

    return sprintf('%02d:%02d', $hours, $minutes);
}


    public function start():string
    {
        return $this->start;
    }

    public function end()
    {
        return $this->end;
    }

    public function format():string
    {
        return $this->start.'-'.$this->end;

    }

    public function toMinutes(string $time):int
    {
        [$hours , $minutes] = explode(':' , $time);

        return ((int)$hours * 60) + (int)$minutes;
    }

    public  function durationMinutes():int
    {
        return $this->toMinutes($this->end) -  $this->toMinutes($this->start);
    }

    public function overlaps(self $other): bool
    {
        return $this->toMinutes($this->start)
                < $this->toMinutes($other->end)
            &&
            $this->toMinutes($this->end)
                > $this->toMinutes($other->start);
    }

    public function contains(self $other): bool
    {
        return $this->toMinutes($this->start)
                <= $this->toMinutes($other->start)
            &&
            $this->toMinutes($this->end)
                >= $this->toMinutes($other->end);
    }  
}

