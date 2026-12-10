<?php

declare(strict_types=1);

namespace Tmonier\SyliusDigitalProductPassportPlugin\Service\CompatibleParts;

use Sylius\Component\Core\Model\ProductVariantInterface;
use Tmonier\SyliusCustomerAssetManagementPlugin\Entity\EquipmentModelInterface;
use Tmonier\SyliusCustomerAssetManagementPlugin\Repository\EquipmentModelRepositoryInterface;
use Tmonier\SyliusDigitalProductPassportPlugin\Entity\DigitalProductPassport;

final readonly class CompatiblePartsProvider
{
    public function __construct(
        private ?EquipmentModelRepositoryInterface $equipmentModelRepository = null,
    ) {
    }

    /**
     * Get compatible product variants for a passport's equipment model.
     *
     * @return list<ProductVariantInterface>
     */
    public function getCompatibleParts(DigitalProductPassport $passport): array
    {
        $modelCode = $passport->getEquipmentModelCode();

        if ($modelCode === null || !$this->equipmentModelRepository instanceof EquipmentModelRepositoryInterface) {
            return [];
        }

        $model = $this->equipmentModelRepository->findOneByCode($modelCode);

        if (!$model instanceof EquipmentModelInterface) {
            return [];
        }

        return array_values($model->getCompatibleVariants()->toArray());
    }
}
