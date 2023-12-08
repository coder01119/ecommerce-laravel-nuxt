<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $order_status_id = null;

        if ($this->route("order_status")) {
            $order_status_id = $this->route("order_status")->id;
        }

        return [
            "slug" => [
                Rule::unique("orders_statuses", "slug")->ignore($order_status_id),
            ],
            "name" => "",
            "color" => "",
            "show_in_calendar" => ""
        ];
    }

    public function messages(): array
    {
        return [
            "slug.unique" => "This slug is already used"
        ];
    }
}
