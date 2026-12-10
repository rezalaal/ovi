<?php

 
namespace Booking\Domain;

use InvalidArgumentException;

class WorkingHours
{
    private function __construct(
        private readonly array $hours
    ) {}

    public static function fromArray(array $hours): self
    {
        $validatedHours = [];

        foreach ($hours as $day => $slots) {

            
            if (!is_int($day) || $day < 1 || $day > 7) {
                throw new InvalidArgumentException(
                    "Invalid day number"
                );
            }

            if (!is_array($slots)) {
                throw new InvalidArgumentException(
                    "Invalid working hours"
                );
            }

            $validatedHours[$day] = [];

            foreach ($slots as $slot) {

                if (
                    !is_array($slot) ||
                    count($slot) !== 2 ||
                    !isset($slot[0], $slot[1])
                ) {
                    throw new InvalidArgumentException(
                        "Invalid start-end"
                    );
                }

                $validatedHours[$day][] = TimeSlot::from(
                    $slot[0],
                    $slot[1]
                );
            }
        }

        return new self($validatedHours);
    }

    public function isOpen(int $day): bool
    {
        $this->validateDay($day);

        return !empty($this->hours[$day]);
    }

    public function contains(
        int $day,
        TimeSlot $slot
    ): bool {

        $this->validateDay($day);

        if (!$this->isOpen($day)) {
            return false;
        }

        foreach ($this->hours[$day] as $workingSlot) {

            if ($workingSlot->contains($slot)) {
                return true;
            }
        }

        return false;
    }

    private function validateDay(int $day): void
    {
        if ($day < 1 || $day > 7) {
            throw new InvalidArgumentException(
                "Invalid day number"
            );
        }
    }
}

        

    