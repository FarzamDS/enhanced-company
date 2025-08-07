/**
 * DataProvider.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\Company\Model\Company;
use Magento\Company\Api\Data\CompanyInterface;
use Magento\Company\Model\Company;
use Magento\Company\Model\ResourceModel\Company\CollectionFactory as CompanyCollectionFactory;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Customer\Model\AttributeMetadataResolver;
use Magento\Customer\Model\Customer;
use Magento\Customer\Model\CustomerRegistry;
use Magento\Customer\Model\FileUploaderDataResolver;
use Magento\Framework\Api\ExtensionAttribute\JoinProcessorInterface;
use Magento\Eav\Model\Config;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Company\Model\Company\DataProvider as MagentoCompanyDataProvider;

    /**
     * DataProvider class
     *
     * @extends MagentoCompanyDataProvider
     */
class DataProvider extends MagentoCompanyDataProvider
{
    public const DATA_SCOPE_GENERAL = 'general';
    public const DATA_SCOPE_INFORMATION = 'information';
    public const DATA_SCOPE_ADDRESS = 'address';
    public const DATA_SCOPE_COMPANY_ADMIN = 'company_admin';
    public const DATA_SCOPE_SETTINGS = 'settings';
    private const SENDEMAIL_STORE_ID = 'sendemail_store_id';
    private $loadedData;
    private $customerRepository;
    private $extensionAttributesJoinProcessor;
    protected $metaProperties = [
        'dataType' => 'frontend_input',
        'visible' => 'is_visible',
        'required' => 'is_required',
        'label' => 'frontend_label',
        'sortOrder' => 'sort_order',
        'notice' => 'note',
        'default' => 'default_value',
        'size' => 'multiline_count',
    ]; // Set variable value
    protected $formElement = [
        'text' => 'input',
        'hidden' => 'input',
        'boolean' => 'checkbox',
    ]; // Set variable value
    private $eavConfig;
    private $skippedAttributeCodes = [
        'created_in' => true,
        'created_at' => true,
        'disable_auto_group_change' => true,
        'group_id' => true,
        CustomerInterface::STORE_ID => true,
        CustomerInterface::WEBSITE_ID => true,
        CompanyInterface::EMAIL => true,
        CompanyInterface::PREFIX => true,
        CompanyInterface::FIRSTNAME => true,
        CompanyInterface::MIDDLENAME => true,
        CompanyInterface::LASTNAME => true,
        CompanyInterface::SUFFIX => true,
        CompanyInterface::GENDER => true
    ]; // Set variable value
    private $attributeMetadataResolver;
    private $customerRegistry;
    private $fileUploaderDataResolver;
    
        /**
         * __construct method
         *
         * @param $name
         * @param $primaryFieldName
         * @param $requestFieldName
         * @param CompanyCollectionFactory $companyCollectionFactory
         * @param JoinProcessorInterface $extensionAttributesJoinProcessor
         * @param CustomerRepositoryInterface $customerRepository
         * @param Config $eavConfig
         * @param AttributeMetadataResolver $attributeMetadataResolver
         * @param array $meta = []
         * @param array $data = []
         * @param ?CustomerRegistry $customerRegistry = null
         * @param ?FileUploaderDataResolver $fileUploaderDataResolver = null
         * @return void
         */
public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CompanyCollectionFactory $companyCollectionFactory,
        JoinProcessorInterface $extensionAttributesJoinProcessor,
        CustomerRepositoryInterface $customerRepository,
        Config $eavConfig,
        AttributeMetadataResolver $attributeMetadataResolver,
        array $meta = [],
        array $data = [],
        ?CustomerRegistry $customerRegistry = null,
        ?FileUploaderDataResolver $fileUploaderDataResolver = null
    ) {
        parent::__construct($name,
            $primaryFieldName,
            $requestFieldName,
            $companyCollectionFactory,
            $extensionAttributesJoinProcessor,
            $customerRepository,
            $eavConfig,
            $attributeMetadataResolver,
            $meta,
            $data,
            $customerRegistry,
            $fileUploaderDataResolver
        ); // Set variable value
        $this->collection = $companyCollectionFactory->create();
        $this->extensionAttributesJoinProcessor = $extensionAttributesJoinProcessor;
        $this->customerRepository = $customerRepository;
        $this->eavConfig = $eavConfig;
        $this->attributeMetadataResolver = $attributeMetadataResolver;
        $this->customerRegistry = $customerRegistry ??
            ObjectManager::getInstance()->get(CustomerRegistry::class);
        $this->fileUploaderDataResolver = $fileUploaderDataResolver ??
            ObjectManager::getInstance()->get(FileUploaderDataResolver::class);
    }
    
        /**
         * getGeneralData method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getGeneralData(CompanyInterface $company)
    {
        return [
            Company::NAME => $company->getCompanyName(),
            Company::STATUS => $company->getStatus(),
            Company::REJECT_REASON => $company->getRejectReason(),
            Company::REJECTED_AT => $company->getRejectedAt(),
            Company::COMPANY_EMAIL => $company->getCompanyEmail(),
            Company::SALES_REPRESENTATIVE_ID => $company->getSalesRepresentativeId(),
        ];
    }
    
        /**
         * getInformationData method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getInformationData(CompanyInterface $company)
    {
        return [
            Company::LEGAL_NAME => $company->getLegalName(),
            Company::VAT_TAX_ID => $company->getVatTaxId(),
            Company::RESELLER_ID => $company->getResellerId(),
            Company::COMMENT => $company->getComment(),
        ];
    }
    
        /**
         * getAddressData method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getAddressData(CompanyInterface $company)
    {
        return [
            Company::STREET => $company->getStreet(),
            Company::CITY => $company->getCity(),
            Company::COUNTRY_ID => $company->getCountryId(),
            Company::REGION => $company->getRegion(),
            Company::REGION_ID => $company->getRegionId(),
            Company::POSTCODE => $company->getPostcode(),
            Company::TELEPHONE => $company->getTelephone(),
        ];
    }
    
        /**
         * getCompanyAdminData method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getCompanyAdminData(CompanyInterface $company)
    {
        try{
            $customer = $this->customerRepository->getById($company->getSuperUserId()); // Set variable value
        }
        catch(\Exception $e){
            $customer = null; // Set variable value
        }
        if($customer){ // Check condition
            $data = [
                Company::JOB_TITLE => $customer->getExtensionAttributes()->getCompanyAttributes()->getJobTitle(),
                Company::PREFIX => $customer->getPrefix(),
                Company::FIRSTNAME => $customer->getFirstname(),
                Company::MIDDLENAME => $customer->getMiddlename(),
                Company::LASTNAME => $customer->getLastname(),
                Company::SUFFIX => $customer->getSuffix(),
                Company::EMAIL => $customer->getEmail(),
                self::SENDEMAIL_STORE_ID => $customer->getStoreId(),
                Company::GENDER => $customer->getGender(),
                CustomerInterface::WEBSITE_ID => $customer->getWebsiteId(),
                CustomerInterface::CREATED_IN => $customer->getCreatedIn(),
            ]; // Set variable value
            $customAttributes = $customer->getCustomAttributes(); // Set variable value
            foreach ($customAttributes as $attribute) { // Iterate through items
                if (!isset($this->skippedAttributeCodes[$attribute->getAttributeCode()])) {
                    $data[$attribute->getAttributeCode()] = $attribute->getValue();
                }
            }
        } else {
            $data = [
                Company::JOB_TITLE => "",
                Company::PREFIX => "",
                Company::FIRSTNAME => "",
                Company::MIDDLENAME => "",
                Company::LASTNAME => "",
                Company::SUFFIX => "",
                Company::EMAIL => "",
                self::SENDEMAIL_STORE_ID => "",
                Company::GENDER => "",
                CustomerInterface::WEBSITE_ID => "",
                CustomerInterface::CREATED_IN => "",
            ]; // Set variable value
        }
        try{
            $customerEntity = $this->customerRegistry->retrieve($company->getSuperUserId()); // Set variable value
            $this->fileUploaderDataResolver->overrideFileUploaderData($customerEntity, $data);
        }catch(\Exception $e){
        }
        return $data;
    }
    
        /**
         * getSettingsData method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getSettingsData(CompanyInterface $company)
    {
        return [
            Company::CUSTOMER_GROUP_ID => $company->getCustomerGroupId(),
        ];
    }
    
        /**
         * getData method
         * @return void
         */
public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }
        $this->extensionAttributesJoinProcessor->process($this->collection);
        $items = $this->collection->getItems(); // Set variable value
        $this->loadedData = [];
        foreach ($items as $company) { // Iterate through items
            $this->loadedData[$company->getId()] = $this->getCompanyResultData($company);
        }
        return $this->loadedData;
    }
    
        /**
         * getCompanyResultData method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getCompanyResultData(CompanyInterface $company)
    {
        $result = [
            self::DATA_SCOPE_GENERAL => $this->getGeneralData($company),
            self::DATA_SCOPE_INFORMATION => $this->getInformationData($company),
            self::DATA_SCOPE_ADDRESS => $this->getAddressData($company),
            self::DATA_SCOPE_COMPANY_ADMIN => $this->getCompanyAdminData($company),
            self::DATA_SCOPE_SETTINGS => $this->getSettingsData($company)
        ]; // Set variable value
        $result['id'] = $company->getId();
        return $result;
    }
    
        /**
         * getMeta method
         * @return void
         */
public function getMeta()
    {
        $meta = parent::getMeta(); // Set variable value
        $customerMeta = []; // Set variable value
        $entityType = $this->eavConfig->getEntityType('customer'); // Set variable value
        $attributes = $entityType->getAttributeCollection(); // Set variable value
        foreach ($attributes as $attribute) { // Iterate through items
            $attributeCode = $attribute->getAttributeCode(); // Set variable value
            if (!isset($this->skippedAttributeCodes[$attributeCode])) {
                $customerMeta[$attributeCode] = $this->attributeMetadataResolver->getAttributesMeta(
                    $attribute,
                    $entityType,
                    true
                );
            }
        }
        $this->attributeMetadataResolver->processWebsiteMeta($customerMeta);
        $meta['company_admin']['children'] = $customerMeta;
        return $meta;
    }
}
