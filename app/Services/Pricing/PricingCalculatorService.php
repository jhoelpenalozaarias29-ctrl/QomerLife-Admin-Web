<?php

namespace App\Services\Pricing;

class PricingCalculatorService
{
    public const DEFAULT_PET_PRICE = 3.00;
    public const DEFAULT_ALUMINUM_PRICE = 27.00;
    public const DEFAULT_CONVERSION_FACTOR = 100;

    /**
     * Determina el tipo de material estandarizado: 'PET', 'ALUMINIO' o 'OTRO'
     */
    public function normalizeMaterial(string $material): string
    {
        $mat = mb_strtoupper(trim($material));
        if (str_contains($mat, 'PET') || str_contains($mat, 'BOTELLA') || str_contains($mat, 'PLASTIC')) {
            return 'PET';
        }
        if (str_contains($mat, 'ALUM') || str_contains($mat, 'LATA') || str_contains($mat, 'CAN')) {
            return 'ALUMINIO';
        }
        return 'OTRO';
    }

    /**
     * Obtiene el precio por kilo aplicable según el material
     */
    public function getPriceForMaterial(string $material, array $settings): float
    {
        $norm = $this->normalizeMaterial($material);
        if ($norm === 'PET') {
            return (float) ($settings['precioKiloPet'] ?? self::DEFAULT_PET_PRICE);
        }
        if ($norm === 'ALUMINIO') {
            return (float) ($settings['precioKiloAluminio'] ?? self::DEFAULT_ALUMINUM_PRICE);
        }
        return 0.0;
    }

    /**
     * Obtiene el factor de conversión vigente (EcoPoints por Bs 1)
     */
    public function getConversionFactor(array $settings): float
    {
        $factor = (float) ($settings['factorConversion'] ?? self::DEFAULT_CONVERSION_FACTOR);
        return $factor > 0 ? $factor : self::DEFAULT_CONVERSION_FACTOR;
    }

    /**
     * Calcula el valor comercial en Bolivianos (Bs)
     * Fórmula: Valor = (Peso en gramos / 1000) * Precio por kilogramo
     */
    public function calculateCommercialValue(float $weightGrams, float $pricePerKg): float
    {
        if ($weightGrams <= 0 || $pricePerKg <= 0) {
            return 0.0;
        }
        return ($weightGrams / 1000.0) * $pricePerKg;
    }

    /**
     * Calcula los EcoPoints redondeando al entero más cercano
     * Fórmula: EcoPoints = Valor comercial * Factor de conversión
     */
    public function calculateEcoPoints(float $commercialValue, float $conversionFactor): int
    {
        if ($commercialValue <= 0 || $conversionFactor <= 0) {
            return 0;
        }
        return (int) round($commercialValue * $conversionFactor);
    }

    /**
     * Cálculo completo para un producto dado su peso y material
     */
    public function calculateForProduct(string $material, float $weightGrams, array $settings): array
    {
        $pricePerKg = $this->getPriceForMaterial($material, $settings);
        $factor = $this->getConversionFactor($settings);
        $commercialValue = $this->calculateCommercialValue($weightGrams, $pricePerKg);
        $ecoPoints = $this->calculateEcoPoints($commercialValue, $factor);

        return [
            'materialNormalizado'      => $this->normalizeMaterial($material),
            'pesoGramos'               => $weightGrams,
            'precioKiloAplicado'       => $pricePerKg,
            'factorConversionAplicado' => $factor,
            'valorComercial'           => round($commercialValue, 4),
            'ecoPoints'                => $ecoPoints,
        ];
    }

    /**
     * Cálculo automático del costo en EcoPoints para un incentivo a partir de su valor en Bs
     * Fórmula: EcoPoints = round(Valor en Bs * Factor de conversión)
     */
    public function calculateForIncentive(float $valorBs, array $settings): array
    {
        $factor = $this->getConversionFactor($settings);
        $cleanValorBs = $valorBs > 0 ? round($valorBs, 2) : 0.0;
        $ecoPoints = $this->calculateEcoPoints($cleanValorBs, $factor);

        return [
            'valorBs'                  => $cleanValorBs,
            'factorConversionAplicado' => $factor,
            'ecoPointsRequired'        => $ecoPoints,
        ];
    }
}
