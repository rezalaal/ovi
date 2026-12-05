<?php

namespace Booking\Domain;
use InvalidArgumentException;

/*
properties + 
from()
durationMinutes()
format()
*/


class TimeSlot
{
    private readonly string $start;
    private readonly string $end;
 
    public function __construct(string $start , string $end)
    {

        $this->start=$start;
        $this->end=$end;
    }

    public static function from (string $start , string $end):self
    {

        $pattern = '/^(?:[01]\d|2[0-3]):[0-5]\d$/';

        if (!preg_match($pattern, $start)) {
            throw new InvalidArgumentException('Invalid start time');
        }

        if (!preg_match($pattern, $end)) {
            throw new InvalidArgumentException('Invalid end time');
        }

        
         if($start >= $end)
         {
             throw new InvalidArgumentException("invalid time slot");

           
         }
        
         return new self ($start , $end); 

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


}

