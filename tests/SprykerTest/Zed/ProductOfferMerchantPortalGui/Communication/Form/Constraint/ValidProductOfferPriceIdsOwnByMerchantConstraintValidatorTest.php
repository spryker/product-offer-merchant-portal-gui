<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductOfferMerchantPortalGui\Communication\Form\Constraint;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\PriceProductOfferCollectionTransfer;
use Generated\Shared\Transfer\PriceProductOfferTransfer;
use Generated\Shared\Transfer\PriceProductTransfer;
use Generated\Shared\Transfer\ProductOfferTransfer;
use SprykerTest\Zed\ProductOfferMerchantPortalGui\ProductOfferMerchantPortalGuiCommunicationTester;
use Symfony\Component\Validator\ConstraintViolationListInterface;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductOfferMerchantPortalGui
 * @group Communication
 * @group Form
 * @group Constraint
 * @group ValidProductOfferPriceIdsOwnByMerchantConstraintValidatorTest
 * Add your own group annotations below this line
 */
class ValidProductOfferPriceIdsOwnByMerchantConstraintValidatorTest extends Unit
{
    protected const string MERCHANT_REFERENCE = 'MER-PRICE-OWNERSHIP-TEST';

    protected ProductOfferMerchantPortalGuiCommunicationTester $tester;

    public function testValidateAddsViolationWhenPriceBelongsToAnotherProductOffer(): void
    {
        // Arrange
        $ownPriceProductOfferTransfer = $this->havePriceProductOffer();
        $foreignPriceProductOfferTransfer = $this->havePriceProductOffer();

        // Act
        $constraintViolationList = $this->validate(
            $ownPriceProductOfferTransfer->getFkProductOfferOrFail(),
            $foreignPriceProductOfferTransfer->getIdPriceProductOfferOrFail(),
        );

        // Assert
        $this->assertCount(1, $constraintViolationList);
    }

    public function testValidateAddsNoViolationWhenPriceBelongsToTheProductOffer(): void
    {
        // Arrange
        $priceProductOfferTransfer = $this->havePriceProductOffer();

        // Act
        $constraintViolationList = $this->validate(
            $priceProductOfferTransfer->getFkProductOfferOrFail(),
            $priceProductOfferTransfer->getIdPriceProductOfferOrFail(),
        );

        // Assert
        $this->assertCount(0, $constraintViolationList);
    }

    protected function havePriceProductOffer(): PriceProductOfferTransfer
    {
        return $this->tester->havePriceProductOffer([
            PriceProductTransfer::SKU_PRODUCT_ABSTRACT => $this->tester->haveProduct()->getAbstractSkuOrFail(),
        ]);
    }

    protected function validate(int $idProductOffer, int $idPriceProductOffer): ConstraintViolationListInterface
    {
        $priceProductOfferCollectionTransfer = (new PriceProductOfferCollectionTransfer())->addPriceProductOffer(
            (new PriceProductOfferTransfer())
                ->setIdPriceProductOffer($idPriceProductOffer)
                ->setProductOffer(
                    (new ProductOfferTransfer())
                        ->setIdProductOffer($idProductOffer)
                        ->setMerchantReference(static::MERCHANT_REFERENCE),
                ),
        );

        return $this->tester->getFactory()
            ->getValidationAdapter()
            ->createValidator()
            ->validate($priceProductOfferCollectionTransfer, $this->tester->getFactory()->createValidProductOfferPriceIdsOwnByMerchantConstraint());
    }
}
