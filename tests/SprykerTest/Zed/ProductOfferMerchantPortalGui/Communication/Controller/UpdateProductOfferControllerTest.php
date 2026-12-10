<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductOfferMerchantPortalGui\Communication\Controller;

use Codeception\Stub;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\MerchantTransfer;
use Generated\Shared\Transfer\MerchantUserTransfer;
use Generated\Shared\Transfer\ProductOfferTransfer;
use Spryker\Shared\GuiTable\Http\GuiTableDataRequestExecutorInterface;
use Spryker\Zed\GuiTable\Communication\GuiTableCommunicationFactory;
use Spryker\Zed\ProductOfferMerchantPortalGui\Communication\Controller\UpdateProductOfferController;
use Spryker\Zed\ProductOfferMerchantPortalGui\Dependency\Facade\ProductOfferMerchantPortalGuiToMerchantUserFacadeBridge;
use Spryker\Zed\ProductOfferMerchantPortalGui\ProductOfferMerchantPortalGuiDependencyProvider;
use SprykerTest\Zed\ProductOfferMerchantPortalGui\ProductOfferMerchantPortalGuiCommunicationTester;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductOfferMerchantPortalGui
 * @group Communication
 * @group Controller
 * @group UpdateProductOfferControllerTest
 * Add your own group annotations below this line
 */
class UpdateProductOfferControllerTest extends Unit
{
    protected const string PARAM_ID_PRODUCT_OFFER = 'product-offer-id';

    protected const string MERCHANT_REFERENCE_OWNER = 'MER-OFFER-OWNER';

    protected const string MERCHANT_REFERENCE_OTHER = 'MER-OTHER-MERCHANT';

    protected ProductOfferMerchantPortalGuiCommunicationTester $tester;

    public function testPriceTableDataActionThrowsNotFoundExceptionWhenProductOfferIsNotOwnedByCurrentMerchant(): void
    {
        // Arrange
        $productOfferTransfer = $this->tester->haveProductOffer([ProductOfferTransfer::MERCHANT_REFERENCE => static::MERCHANT_REFERENCE_OWNER]);
        $this->setCurrentMerchantReference(static::MERCHANT_REFERENCE_OTHER);

        // Expect
        $this->expectException(NotFoundHttpException::class);

        // Act
        (new UpdateProductOfferController())->priceTableDataAction($this->createPriceTableDataRequest($productOfferTransfer));
    }

    public function testPriceTableDataActionReturnsGuiTableDataResponseWhenProductOfferIsOwnedByCurrentMerchant(): void
    {
        // Arrange
        $productOfferTransfer = $this->tester->haveProductOffer([ProductOfferTransfer::MERCHANT_REFERENCE => static::MERCHANT_REFERENCE_OWNER]);
        $this->setCurrentMerchantReference($productOfferTransfer->getMerchantReferenceOrFail());
        $expectedResponse = new JsonResponse();
        $this->setGuiTableDataRequestExecutorResponse($expectedResponse);

        // Act
        $response = (new UpdateProductOfferController())->priceTableDataAction($this->createPriceTableDataRequest($productOfferTransfer));

        // Assert
        $this->assertSame($expectedResponse, $response);
    }

    protected function setCurrentMerchantReference(string $merchantReference): void
    {
        $merchantUserTransfer = (new MerchantUserTransfer())
            ->setMerchant((new MerchantTransfer())->setMerchantReference($merchantReference));

        $this->tester->setDependency(
            ProductOfferMerchantPortalGuiDependencyProvider::FACADE_MERCHANT_USER,
            Stub::make(ProductOfferMerchantPortalGuiToMerchantUserFacadeBridge::class, [
                'getCurrentMerchantUser' => $merchantUserTransfer,
            ]),
        );
    }

    protected function setGuiTableDataRequestExecutorResponse(JsonResponse $response): void
    {
        $this->tester->setDependency(
            ProductOfferMerchantPortalGuiDependencyProvider::SERVICE_GUI_TABLE_HTTP_DATA_REQUEST_EXECUTOR,
            Stub::makeEmpty(GuiTableDataRequestExecutorInterface::class, ['execute' => $response]),
        );
        $this->tester->setDependency(
            ProductOfferMerchantPortalGuiDependencyProvider::SERVICE_GUI_TABLE_FACTORY,
            (new GuiTableCommunicationFactory())->createGuiTableFactory(),
        );
    }

    protected function createPriceTableDataRequest(ProductOfferTransfer $productOfferTransfer): Request
    {
        return new Request([static::PARAM_ID_PRODUCT_OFFER => $productOfferTransfer->getIdProductOfferOrFail()]);
    }
}
