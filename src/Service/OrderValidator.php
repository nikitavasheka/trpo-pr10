<?php
namespace App\Service;

class OrderValidator
{
    public function normalize(array $input): array
    {
        $result = [];
        foreach (['name','email','delivery','address','comment'] as $field) {
            $value = $input[$field] ?? '';
            $result[$field] = is_string($value) ? trim($value) : '';
        }
        return $result;
    }
    public function validate(array $data, array $methods): array
    {
        $errors = [];
        if ($data['name'] === '') $errors['name'] = 'Введите имя.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Введите корректный email.';
        if (!isset($methods[$data['delivery']])) $errors['delivery'] = 'Выберите способ доставки.';
        if ($data['delivery'] === 'courier' && $data['address'] === '') $errors['address'] = 'Введите адрес доставки.';
        foreach (['name'=>200,'email'=>254,'address'=>500,'comment'=>1000] as $field=>$limit) {
            if (strlen($data[$field]) > $limit) $errors[$field] = 'Слишком длинное значение.';
        }
        return $errors;
    }
}
