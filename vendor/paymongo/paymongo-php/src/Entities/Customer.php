<?php

namespace Paymongo\Entities;

class Customer extends \Paymongo\Entities\BaseEntity
{
    public $id;
    public $default_device;
    public $default_payment_method_id;
    public $email;
    public $first_name;
    public $last_name;
    public $livemode;
    public $organization_id;
    public $phone;
    public $created_at;
    public $updated_at;

    public function __construct($apiResource)
    {
        $attributes = $apiResource->attributes;

        $this->id = $apiResource->id;
        $this->default_device = $attributes['default_device'];
        $this->default_payment_method_id = $attributes['default_payment_method_id'];
        $this->email = $attributes['email'];
        $this->first_name = $attributes['first_name'];
        $this->last_name = $attributes['last_name'];
        $this->livemode = $attributes['livemode'];
        $this->organization_id = $attributes['organization_id'];
        $this->phone = $attributes['phone'];
        $this->created_at = $attributes['created_at'];
        $this->updated_at = $attributes['updated_at'];
    }
}