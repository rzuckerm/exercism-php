<?php

declare(strict_types=1);

class ComplexNumbers
{
    public function __construct(public float $real = 0, public float $imaginary = 0)
    {
    }

    public function add(ComplexNumbers $rhs): ComplexNumbers
    {
        return new ComplexNumbers($this->real + $rhs->real, $this->imaginary + $rhs->imaginary);
    }

    public function sub(ComplexNumbers $rhs): ComplexNumbers
    {
        return new ComplexNumbers($this->real - $rhs->real, $this->imaginary - $rhs->imaginary);
    }

    public function mul(ComplexNumbers $rhs): ComplexNumbers
    {
        return new ComplexNumbers(
            $this->real * $rhs->real - $this->imaginary * $rhs->imaginary,
            $this->imaginary * $rhs->real + $this->real * $rhs->imaginary
        );
    }

    public function div(ComplexNumbers $rhs): ComplexNumbers
    {
        $den = $rhs->real * $rhs->real + $rhs->imaginary * $rhs->imaginary;
        return new ComplexNumbers(
            ($this->real * $rhs->real + $this->imaginary * $rhs->imaginary) / $den,
            ($this->imaginary * $rhs->real - $this->real * $rhs->imaginary) / $den
        );
    }

    public function abs(): float
    {
        return hypot($this->real, $this->imaginary);
    }

    public function conjugate(): ComplexNumbers
    {
        return new ComplexNumbers($this->real, -$this->imaginary);
    }

    public function exp(): ComplexNumbers
    {
        $r = exp($this->real);
        return new ComplexNumbers($r * cos($this->imaginary), $r * sin($this->imaginary));
    }
}
