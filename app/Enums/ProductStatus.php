<?php

namespace App\Enums;

enum Product_status:string
{
    case PRODUCT_HIDDEN = "hidden";

    case PRODUCT_SHOWN = "available";
}
