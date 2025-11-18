<?php

class Bisection
{
    public static function polynomial($a0, $a1, $a2, $x) {
        return $a0 + $a1 * $x + $a2 * $x * $x;
    }

    public static function solve($a0, $a1, $a2, $left, $right, $eps, $maxIter, $fValue) {
        $fLeft = self::polynomial($a0, $a1, $a2, $left) - $fValue;
        $fRight = self::polynomial($a0, $a1, $a2, $right) - $fValue;

        if (is_nan($fLeft) || is_nan($fRight) || $fLeft * $fRight > 0) {
            return ["success" => false, "root" => null, "error" => null];
        }

        $mid = $left;
        $err = abs($right - $left);
        $iter = 0;

        while ($err > $eps && $iter < $maxIter) {
            $mid = 0.5 * ($left + $right);
            $fMid = self::polynomial($a0, $a1, $a2, $mid) - $fValue;

            if (abs($fMid) < $eps) {
                $err = abs($fMid);
                break;
            }

            if ($fLeft * $fMid <= 0) {
                $right = $mid;
                $fRight = $fMid;
            } else {
                $left = $mid;
                $fLeft = $fMid;
            }

            $err = abs($right - $left);
            $iter++;
        }

        return ["success" => true, "root" => $mid, "error" => $err];
    }
}
