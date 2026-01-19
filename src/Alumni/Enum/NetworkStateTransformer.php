<?php

namespace App\Alumni\Enum;

use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

class NetworkStateTransformer implements DataTransformerInterface
{

    public function transform($value): array
    {
        if (!$value) {
            return [];
        }

        return array_map(fn($item) => NetworkState::from($item), $value);
    }

    public function reverseTransform($value): array
    {
        if (!$value) {
            return [];
        }

        try {
            return array_map(fn($item) => NetworkState::from($item->value), $value);
        } catch (\ValueError $e) {
            throw new TransformationFailedException('Invalid role value.');
        }
    }

}