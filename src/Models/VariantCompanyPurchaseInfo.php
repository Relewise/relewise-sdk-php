<?php declare(strict_types=1);

namespace Relewise\Models;

use DateTime;
use JsonSerializable;

class VariantCompanyPurchaseInfo implements JsonSerializable
{
    /** The current company's most recent purchase of this variant, or null if only its parent purchased it. */
    public ?DateTime $mostRecentPurchasedUtc;
    public ?VariantPurchaseInfo $purchasedByParentCompany;
    
    public static function create(?DateTime $mostRecentPurchasedUtc, ?VariantPurchaseInfo $purchasedByParentCompany) : VariantCompanyPurchaseInfo
    {
        $result = new VariantCompanyPurchaseInfo();
        $result->mostRecentPurchasedUtc = $mostRecentPurchasedUtc;
        $result->purchasedByParentCompany = $purchasedByParentCompany;
        return $result;
    }
    
    public static function hydrate(array $arr) : VariantCompanyPurchaseInfo
    {
        $result = new VariantCompanyPurchaseInfo();
        if (array_key_exists("mostRecentPurchasedUtc", $arr))
        {
            $result->mostRecentPurchasedUtc = new DateTime($arr["mostRecentPurchasedUtc"]);
        }
        if (array_key_exists("purchasedByParentCompany", $arr))
        {
            $result->purchasedByParentCompany = VariantPurchaseInfo::hydrate($arr["purchasedByParentCompany"]);
        }
        return $result;
    }
    
    /** The current company's most recent purchase of this variant, or null if only its parent purchased it. */
    function setMostRecentPurchasedUtc(?DateTime $mostRecentPurchasedUtc)
    {
        $this->mostRecentPurchasedUtc = $mostRecentPurchasedUtc;
        return $this;
    }
    
    function setPurchasedByParentCompany(?VariantPurchaseInfo $purchasedByParentCompany)
    {
        $this->purchasedByParentCompany = $purchasedByParentCompany;
        return $this;
    }
    
    public function jsonSerialize(): mixed
    {
        $result = array();
        if (isset($this->mostRecentPurchasedUtc))
        {
            $result["mostRecentPurchasedUtc"] = $this->mostRecentPurchasedUtc->format(DATE_ATOM);
        }
        if (isset($this->purchasedByParentCompany))
        {
            $result["purchasedByParentCompany"] = $this->purchasedByParentCompany;
        }
        return $result;
    }
}
