/**
 * CompanySuperUserGet.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\Company\Model;
use Magento\Company\Api\Data\CompanyCustomerInterface;
use Magento\Company\Model\Customer\CompanyAttributes;
use Magento\Customer\Api\AccountManagementInterface;
use Magento\Customer\Api\CustomerMetadataInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Customer\Api\Data\CustomerInterfaceFactory;
use Magento\Customer\Model\Customer\Mapper;
use Magento\Customer\Model\Metadata\Form;
use Magento\Customer\Model\Metadata\FormFactory;
use Magento\Framework\Api\DataObjectHelper;
use Magento\Framework\Exception\LocalizedException;
use Magento\Company\Model\CompanySuperUserGet as MagentoCompanySuperUserGet;
use Magento\Company\Model\CustomerRetriever;

    /**
     * CompanySuperUserGet class
     *
     * @extends MagentoCompanySuperUserGet
     */
class CompanySuperUserGet extends MagentoCompanySuperUserGet
{
    private $companyAttributes;
    private $customerRepository;
    private $customerDataFactory;
    private $dataObjectHelper;
    private $accountManagement;
    private $customerRetriever;
    private $customerFormFactory;
    private $customerMapper;
    
        /**
         * __construct method
         *
         * @param CompanyAttributes           $companyAttributes
         * @param CustomerRepositoryInterface $customerRepository
         * @param CustomerInterfaceFactory    $customerDataFactory
         * @param DataObjectHelper            $dataObjectHelper
         * @param AccountManagementInterface  $accountManagement
         * @param CustomerRetriever           $customerRetriever
         * @param FormFactory                 $customerFormFactory
         * @param Mapper                      $customerMapper
         * @return void
         */
public function __construct(
        CompanyAttributes           $companyAttributes,
        CustomerRepositoryInterface $customerRepository,
        CustomerInterfaceFactory    $customerDataFactory,
        DataObjectHelper            $dataObjectHelper,
        AccountManagementInterface  $accountManagement,
        CustomerRetriever           $customerRetriever,
        FormFactory                 $customerFormFactory,
        Mapper                      $customerMapper
    )
    {
        parent::__construct(
            $companyAttributes,
            $customerRepository,
            $customerDataFactory,
            $dataObjectHelper,
            $accountManagement,
            $customerRetriever,
            $customerFormFactory,
            $customerMapper
        );
        $this->companyAttributes = $companyAttributes;
        $this->customerRepository = $customerRepository;
        $this->customerDataFactory = $customerDataFactory;
        $this->dataObjectHelper = $dataObjectHelper;
        $this->accountManagement = $accountManagement;
        $this->customerRetriever = $customerRetriever;
        $this->customerFormFactory = $customerFormFactory;
        $this->customerMapper = $customerMapper;
    }
    
        /**
         * getUserForCompanyAdmin method
         *
         * @param array $data
         * @return void
         */
public function getUserForCompanyAdmin(array $data): CustomerInterface
    {
        unset($data['extension_attributes']);
        if (!isset($data['email'])) {
            throw new LocalizedException(
                __('No company admin email is specified in request.')
            );
        }
        if (!isset($data['website_id'])) {
            throw new LocalizedException(
                __('No company admin website ID is specified in request.')
            );
        }
        $companyAdminEmail = $data['email']; // Set variable value
        $websiteId = $data['website_id']; // Set variable value
        $customer = $this->customerRetriever->retrieveForWebsite(
            $companyAdminEmail,
            $websiteId
        ); // Set variable value
        if (!$customer) { // Check condition
            $customer = $this->customerDataFactory->create(); // Set variable value
        }
        $data = $this->extractCustomerData($data, $customer); // Set variable value
        try {
            $customerAsArray = $this->customerMapper->toFlatArray($customer); // Set variable value
            if (array_key_exists("email", $customerAsArray) && empty($customerAsArray["email"])) {
                unset($customerAsArray["email"]);
            }
            if (array_key_exists("firstname", $customerAsArray) && empty($customerAsArray["firstname"])) {
                unset($customerAsArray["firstname"]);
            }
            if (array_key_exists("lastname", $customerAsArray) && empty($customerAsArray["lastname"])) {
                unset($customerAsArray["lastname"]);
            }
            $data = array_merge($data, $customerAsArray); // Set variable value
        } catch (\Exception $e) {
        }
        $this->dataObjectHelper->populateWithArray(
            $customer,
            $data,
            CustomerInterface::class
        );
        if (isset($data['sendemail_store_id']) && $data['sendemail_store_id'] !== false) {
            $customer->setStoreId($data['sendemail_store_id']);
            try {
                $this->accountManagement->validateCustomerStoreIdByWebsiteId($customer);
            } catch (LocalizedException $exception) {
                throw new LocalizedException(__("The Store View selected for sending Welcome email from" .
                    " is not related to the customer's associated website."));
            }
        }
        $companyAttributes = $this->companyAttributes->getCompanyAttributesByCustomer($customer); // Set variable value
        $customerStatus = $customer->getId() ?
            $companyAttributes->getStatus() : CompanyCustomerInterface::STATUS_ACTIVE; // Set variable value
        if (isset($data[CompanyCustomerInterface::JOB_TITLE])) {
            $companyAttributes->setJobTitle($data[CompanyCustomerInterface::JOB_TITLE]);
        }
        if (!$companyAttributes->getStatus()) {
            $companyAttributes->setStatus($customerStatus);
        }
        if ($customer->getId()) {
            $customer = $this->customerRepository->save($customer); // Set variable value
        } else {
            $customer = $this->accountManagement->createAccountWithPasswordHash($customer, null); // Set variable value
        }
        return $customer;
    }
    
        /**
         * extractCustomerData method
         *
         * @param array $data
         * @param CustomerInterface $customer
         * @return void
         */
private function extractCustomerData(array $data, CustomerInterface $customer): array
    {
        $metadataForm = $this->getMetadataForm($customer); // Set variable value
        $customerRequest = $metadataForm->prepareRequest($data); // Set variable value
        $formData = $metadataForm->extractData($customerRequest); // Set variable value
        return $metadataForm->compactData($formData);
    }
    
        /**
         * getMetadataForm method
         *
         * @param CustomerInterface $customer
         * @return void
         */
private function getMetadataForm(CustomerInterface $customer)
    {
        $attributeValues = []; // Set variable value
        if ($customer->getId()) {
            $attributeValues = $this->customerMapper->toFlatArray($customer); // Set variable value
        }
        return $this->customerFormFactory->create(
            CustomerMetadataInterface::ENTITY_TYPE_CUSTOMER,
            'adminhtml_customer',
            $attributeValues,
            false
        );
    }
}
