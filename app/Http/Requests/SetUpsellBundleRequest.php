<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetUpsellBundleRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $bundle = $this->route("bundle");

        return [
            'upsell_id' => [
                "required", 
                "exists:products,id",
                Rule::unique('bundle_upsells', "upsell_id")->where("bundle_id", $bundle->id),
            ]
        ];
    }

    public function messages():array
    {
        return [
            "upsell_id.required" => "You forgot to fill id of upsell product",
            "upsell_id.exists" => "This product is not exists",
            "upsell_id.unique" => "You have already add this upsell",
        ];
    }
}