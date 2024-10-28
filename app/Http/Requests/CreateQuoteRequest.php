<?php

namespace App\Http\Requests;

class CreateQuoteRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "category_id" => "exists:categories,id|nullable",
            "first_name" => "required|string",
            "last_name" => "required|string",
            'email' => "required|email",
            "zipcode" => "required|string",
            "house_number" => "required|string",
            "phone" => "required",
            "date_start" => "required|date",
            "date_end" => "required|date",
            "recaptcha_key" => "required|string",
            "products" => "array",
            "products.*.product_id" => "required|integer",
            "products.*.quantity" => "required|integer",
            "products.*.attributes" => "array",
            "products.*.attributes.*.attribute_value_id" => "required|integer|exists:id,attributes_values",
            "products.*.children" => "array",
            "products.*.children.*.product_id" => "required|integer",
            "products.*.children.*.quantity" => "required|integer",
            "products.*.children.*.attributes" => "array",
            "products.*.children.*.attributes.*.attribute_value_id" => "required|integer|exists:id,attributes_values",
        ];
    }

    public function messages(): array
    {
        return [
            "category_id.exists" => "The category id is not exists",
            "first_name.required" => "You forgot to add first name",
            "last_name.required" => "You forgot to add last name",
            "email.required" => "You forgot to add email",
            'email.email' => "Customer`s email have a wrong format",
            "zipcode.required" => "You forgot to add zipcode",
            "zipcode.required" => "You forgot to add house number",
            "phone.required" => "You forgot to add phone",
            "products.required" => "You forgot to add products",
            "date_start.required" => "You forgot to add start of reservation",
            "date_end.required" => "You forgot to add end of reservation",
            "date_start.date" => "It has to be date",
            "date_end.date" => "It has to be date",
            "products.*.product_id.required" => "Product ID is required for all products",
            "products.*.quantity.required" => "Quantity is required for all products",
            "products.*.children.product_id.required" => "Product ID is required for all products",
            "products.*.children.quantity.required" => "Quantity is required for all products",
        ];
    }
}