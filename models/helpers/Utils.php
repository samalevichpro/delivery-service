<?php

namespace app\models\helpers;

class Utils {

    public static function pg2phpArray($dbarr, $startId = 0) {
        if (($dbarr == null) || ($dbarr == '{}'))
            return array();
        $elements = array();
        $arr = substr($dbarr, strpos($dbarr, '{') + 1, -1);
        $i = 0;
        $in_quotes = false;
        $coma = false;
        $el = '';
        while (1) {
            $char = substr($arr, $i, 1);
            if ($char == '"' && ($i == 0 || substr($arr, $i - 1, 1) != '\\'))
                $in_quotes = !$in_quotes;
            else {
                if ($char == ',' && !$in_quotes)
                    $coma = true;
                else
                    $el .= $char;
            }
            if (($i == strlen($arr) - 1) or $coma) {
                switch ($el) {
                    case 'NULL': $el = null;
                        break;
                    case 't': $el = TRUE;
                        break;
                    case 'f': $el = FALSE;
                        break;
                }
                $elements[$startId++] = $el;
                if (!$coma)
                    break;
                $el = '';
                $coma = false;
            }
            $i++;
        }
        return $elements;
    }

    // преобразовывает php массив в pg масиив text[]  или character varying[]
    public static function php2pgArrayChar($phparr) {
        $r = '{';
        $i = 0;
        $length = count($phparr);
        foreach ($phparr as $iarr) {
            if (strlen($iarr) == 0)
                continue;
            if ($i > 0)
                $r .= ',';
            $r .= '"' . trim($iarr) . '"';
            $i++;
        }
        $r .= '}';
        return $r;
    }

    // преобразовывает php массив в pg масиив text[]  или character varying[]
    public static function php2pgArrayInteger($phparr, $save_null_item = false) {
        $r = '{';
        $i = 0;
        $length = count($phparr);
        foreach ($phparr as $iarr) {


            if (!$save_null_item && strlen($iarr) == 0)
                continue;
            if ($i > 0)
                $r .= ',';


            if ($save_null_item && empty($iarr)) {
                $r .= 'NULL';
            } else {
                $r .= $iarr;
            }
            $i++;
        }
        $r .= '}';



        return $r;
    }

}
