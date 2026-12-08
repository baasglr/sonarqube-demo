<?php
// !!! INTENTIONALLY BAD DEMO CODE - DO NOT DEPLOY !!!
// Planted: very high cognitive complexity, deep nesting, too many parameters, magic numbers,
// bad naming (class/method/variable), duplicated logic, dead code, empty catch, TODO/FIXME,
// commented-out code, long method, == comparisons, return inside finally

class order_processor
{
    public $DATA;
    private $unusedField;

    function Calc_Total($items, $customer, $coupon, $country, $express, $giftWrap, $newsletter, $debug)
    {
        $t = 0;
        $Tmp = null;   // unused
        // TODO: refactor this mess
        // FIXME: tax rules are wrong for Belgium
        if ($items != null) {
            foreach ($items as $i) {
                if ($i['qty'] > 0) {
                    if ($i['type'] == 'book') {
                        if ($country == 'NL') {
                            if ($customer['vip'] == true) {
                                if ($i['price'] > 50) {
                                    $t = $t + ($i['price'] * $i['qty']) * 0.85 * 1.09;
                                } else {
                                    $t = $t + ($i['price'] * $i['qty']) * 0.9 * 1.09;
                                }
                            } else {
                                if ($i['price'] > 50) {
                                    $t = $t + ($i['price'] * $i['qty']) * 0.95 * 1.09;
                                } else {
                                    $t = $t + ($i['price'] * $i['qty']) * 1.09;
                                }
                            }
                        } elseif ($country == 'BE') {
                            if ($customer['vip'] == true) {
                                if ($i['price'] > 50) {
                                    $t = $t + ($i['price'] * $i['qty']) * 0.85 * 1.06;
                                } else {
                                    $t = $t + ($i['price'] * $i['qty']) * 0.9 * 1.06;
                                }
                            } else {
                                if ($i['price'] > 50) {
                                    $t = $t + ($i['price'] * $i['qty']) * 0.95 * 1.06;
                                } else {
                                    $t = $t + ($i['price'] * $i['qty']) * 1.06;
                                }
                            }
                        } else {
                            $t = $t + $i['price'] * $i['qty'];
                        }
                    } else {
                        if ($country == 'NL') {
                            if ($customer['vip'] == true) {
                                if ($i['price'] > 50) {
                                    $t = $t + ($i['price'] * $i['qty']) * 0.85 * 1.21;
                                } else {
                                    $t = $t + ($i['price'] * $i['qty']) * 0.9 * 1.21;
                                }
                            } else {
                                if ($i['price'] > 50) {
                                    $t = $t + ($i['price'] * $i['qty']) * 0.95 * 1.21;
                                } else {
                                    $t = $t + ($i['price'] * $i['qty']) * 1.21;
                                }
                            }
                        } elseif ($country == 'BE') {
                            if ($customer['vip'] == true) {
                                if ($i['price'] > 50) {
                                    $t = $t + ($i['price'] * $i['qty']) * 0.85 * 1.21;
                                } else {
                                    $t = $t + ($i['price'] * $i['qty']) * 0.9 * 1.21;
                                }
                            } else {
                                if ($i['price'] > 50) {
                                    $t = $t + ($i['price'] * $i['qty']) * 0.95 * 1.21;
                                } else {
                                    $t = $t + ($i['price'] * $i['qty']) * 1.21;
                                }
                            }
                        } else {
                            $t = $t + $i['price'] * $i['qty'];
                        }
                    }
                }
            }
        }

        if ($coupon != null) {
            if ($coupon == 'SUMMER') {
                $t = $t - 5;
            } else if ($coupon == 'WINTER') {
                $t = $t - 7.5;
            } else if ($coupon == 'SUMMER') {   // duplicate condition, never reached
                $t = $t - 10;
            }
        }

        if ($express) { $t = $t + 9.95; }
        if ($giftWrap) { $t = $t + 2.5; }

        try {
            $this->log($t);
        } catch (Exception $e) {
        }

        // $t = round($t, 2);
        // return $t * 1.0;

        return $t;
        echo "done";   // unreachable
    }

    function log($m)
    {
        $f = fopen("/tmp/orders.log", "a");
        fwrite($f, $m);
        // file handle never closed
    }

    function getDiscount($x)
    {
        try {
            if ($x > 100) {
                return 10;
            }
            return 0;
        } finally {
            return 5;   // overrides every return above
        }
    }

    function isValid($a)
    {
        if ($a == true) {
            return true;
        } else {
            return false;
        }
    }
}
