<?php declare(strict_types=1);

namespace Relewise\Models;

class VariantResult
{
    public string $variantId;
    public string $displayName;
    public array $specification;
    public array $assortments;
    public array $data;
    public int $rank;
    public ?float $listPrice;
    public ?float $salesPrice;
    /** Contains engagement signals recorded for the current user on this variant. Populated when requested via UserEngagement. */
    public ?ProductEngagementData $userEngagement;
    /** Purchase information for this variant when requested and the current company or its parent has purchased it. */
    public ?VariantCompanyPurchaseInfo $purchasedByUserCompany;
    /** Purchase information for this variant and the current user, when requested and known. */
    public ?VariantPurchaseInfo $purchasedByUser;
    
    public static function create(string $variantId, int $rank) : VariantResult
    {
        $result = new VariantResult();
        $result->variantId = $variantId;
        $result->rank = $rank;
        return $result;
    }
    
    public static function hydrate(array $arr) : VariantResult
    {
        $result = new VariantResult();
        if (array_key_exists("variantId", $arr))
        {
            $result->variantId = $arr["variantId"];
        }
        if (array_key_exists("displayName", $arr))
        {
            $result->displayName = $arr["displayName"];
        }
        if (array_key_exists("specification", $arr))
        {
            $result->specification = array();
            foreach($arr["specification"] as $key => $value)
            {
                $result->specification[$key] = $value;
            }
        }
        if (array_key_exists("assortments", $arr))
        {
            $result->assortments = array();
            foreach($arr["assortments"] as &$value)
            {
                array_push($result->assortments, $value);
            }
        }
        if (array_key_exists("data", $arr))
        {
            $result->data = array();
            foreach($arr["data"] as $key => $value)
            {
                $result->data[$key] = DataValue::hydrate($value);
            }
        }
        if (array_key_exists("rank", $arr))
        {
            $result->rank = $arr["rank"];
        }
        if (array_key_exists("listPrice", $arr))
        {
            $result->listPrice = $arr["listPrice"];
        }
        if (array_key_exists("salesPrice", $arr))
        {
            $result->salesPrice = $arr["salesPrice"];
        }
        if (array_key_exists("userEngagement", $arr))
        {
            $result->userEngagement = ProductEngagementData::hydrate($arr["userEngagement"]);
        }
        if (array_key_exists("purchasedByUserCompany", $arr))
        {
            $result->purchasedByUserCompany = VariantCompanyPurchaseInfo::hydrate($arr["purchasedByUserCompany"]);
        }
        if (array_key_exists("purchasedByUser", $arr))
        {
            $result->purchasedByUser = VariantPurchaseInfo::hydrate($arr["purchasedByUser"]);
        }
        return $result;
    }
    
    function setVariantId(string $variantId)
    {
        $this->variantId = $variantId;
        return $this;
    }
    
    function setDisplayName(string $displayName)
    {
        $this->displayName = $displayName;
        return $this;
    }
    
    function addToSpecification(string $key, string $value)
    {
        if (!isset($this->specification))
        {
            $this->specification = array();
        }
        $this->specification[$key] = $value;
        return $this;
    }
    
    /** @param array<string, string> $specification associative array. */
    function setSpecificationFromAssociativeArray(array $specification)
    {
        $this->specification = $specification;
        return $this;
    }
    
    function setAssortments(int ... $assortments)
    {
        $this->assortments = $assortments;
        return $this;
    }
    
    /** @param int[] $assortments new value. */
    function setAssortmentsFromArray(array $assortments)
    {
        $this->assortments = $assortments;
        return $this;
    }
    
    function addToAssortments(int $assortments)
    {
        if (!isset($this->assortments))
        {
            $this->assortments = array();
        }
        array_push($this->assortments, $assortments);
        return $this;
    }
    
    function addToData(string $key, DataValue $value)
    {
        if (!isset($this->data))
        {
            $this->data = array();
        }
        $this->data[$key] = $value;
        return $this;
    }
    
    /** @param array<string, DataValue> $data associative array. */
    function setDataFromAssociativeArray(array $data)
    {
        $this->data = $data;
        return $this;
    }
    
    function setRank(int $rank)
    {
        $this->rank = $rank;
        return $this;
    }
    
    function setListPrice(?float $listPrice)
    {
        $this->listPrice = $listPrice;
        return $this;
    }
    
    function setSalesPrice(?float $salesPrice)
    {
        $this->salesPrice = $salesPrice;
        return $this;
    }
    
    /** Contains engagement signals recorded for the current user on this variant. Populated when requested via UserEngagement. */
    function setUserEngagement(?ProductEngagementData $userEngagement)
    {
        $this->userEngagement = $userEngagement;
        return $this;
    }
    
    /** Purchase information for this variant when requested and the current company or its parent has purchased it. */
    function setPurchasedByUserCompany(?VariantCompanyPurchaseInfo $purchasedByUserCompany)
    {
        $this->purchasedByUserCompany = $purchasedByUserCompany;
        return $this;
    }
    
    /** Purchase information for this variant and the current user, when requested and known. */
    function setPurchasedByUser(?VariantPurchaseInfo $purchasedByUser)
    {
        $this->purchasedByUser = $purchasedByUser;
        return $this;
    }
}
