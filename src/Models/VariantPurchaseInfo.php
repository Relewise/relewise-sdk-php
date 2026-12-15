<?php declare(strict_types=1);

namespace Relewise\Models;

use DateTime;
use JsonSerializable;

class VariantPurchaseInfo implements JsonSerializable
{
    public DateTime $mostRecentPurchasedUtc;
    
    public static function create(DateTime $mostRecentPurchasedUtc) : VariantPurchaseInfo
    {
        $result = new VariantPurchaseInfo();
        $result->mostRecentPurchasedUtc = $mostRecentPurchasedUtc;
        return $result;
    }
    
    public static function hydrate(array $arr) : VariantPurchaseInfo
    {
        $result = new VariantPurchaseInfo();
        if (array_key_exists("mostRecentPurchasedUtc", $arr))
        {
            $result->mostRecentPurchasedUtc = new DateTime($arr["mostRecentPurchasedUtc"]);
        }
        return $result;
    }
    
    function setMostRecentPurchasedUtc(DateTime $mostRecentPurchasedUtc)
    {
        $this->mostRecentPurchasedUtc = $mostRecentPurchasedUtc;
        return $this;
    }
    
    public function jsonSerialize(): mixed
    {
        $result = array();
        if (isset($this->mostRecentPurchasedUtc))
        {
            $result["mostRecentPurchasedUtc"] = $this->mostRecentPurchasedUtc->format(DATE_ATOM);
        }
        return $result;
    }
}
