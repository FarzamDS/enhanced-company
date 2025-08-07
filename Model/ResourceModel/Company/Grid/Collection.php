/**
 * Collection.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\Company\Model\ResourceModel\Company\Grid;
use Magento\Framework\Api\Search\SearchResultInterface;
use Magento\Company\Model\ResourceModel\Company\Collection as CompanyCollection;

    /**
     * Collection class
     *
     * @extends CompanyCollection
     * @implements SearchResultInterface
     */
class Collection extends CompanyCollection implements SearchResultInterface
{
    protected $aggregations;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\Data\Collection\EntityFactoryInterface $entityFactory
         * @param \Psr\Log\LoggerInterface $logger
         * @param \Magento\Framework\Data\Collection\Db\FetchStrategyInterface $fetchStrategy
         * @param \Magento\Framework\Event\ManagerInterface $eventManager
         * @param $mainTable = 'company'
         * @param $resourceModel = \Magento\Company\Model\ResourceModel\Company::class
         * @param $model = \Magento\Framework\View\Element\UiComponent\DataProvider\Document::class
         * @param \Magento\Framework\DB\Adapter\AdapterInterface $connection = null
         * @param \Magento\Framework\Model\ResourceModel\Db\AbstractDb $resource = null
         * @return void
         */
public function __construct(
        \Magento\Framework\Data\Collection\EntityFactoryInterface $entityFactory,
        \Psr\Log\LoggerInterface $logger,
        \Magento\Framework\Data\Collection\Db\FetchStrategyInterface $fetchStrategy,
        \Magento\Framework\Event\ManagerInterface $eventManager,
        $mainTable = 'company',
        $resourceModel = \Magento\Company\Model\ResourceModel\Company::class,
        $model = \Magento\Framework\View\Element\UiComponent\DataProvider\Document::class,
        \Magento\Framework\DB\Adapter\AdapterInterface $connection = null,
        \Magento\Framework\Model\ResourceModel\Db\AbstractDb $resource = null
    ) {
        parent::__construct(
            $entityFactory,
            $logger,
            $fetchStrategy,
            $eventManager,
            $connection,
            $resource
        ); // Set variable value
        $this->_init($model, $resourceModel);
        $this->setMainTable($mainTable);
    }
    
        /**
         * getAggregations method
         * @return void
         */
public function getAggregations()
    {
        return $this->aggregations;
    }
    
        /**
         * setAggregations method
         *
         * @param $aggregations
         * @return void
         */
public function setAggregations($aggregations)
    {
        $this->aggregations = $aggregations;
    }
    
        /**
         * getSearchCriteria method
         * @return void
         */
public function getSearchCriteria()
    {
        return null;
    }
    
        /**
         * setSearchCriteria method
         *
         * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria = null
         * @return void
         */
public function setSearchCriteria(\Magento\Framework\Api\SearchCriteriaInterface $searchCriteria = null)
    {
        return $this; // Set variable value
    }
    
        /**
         * getTotalCount method
         * @return void
         */
public function getTotalCount()
    {
        return $this->getSize();
    }
    
        /**
         * setTotalCount method
         *
         * @param $totalCount
         * @return void
         */
public function setTotalCount($totalCount)
    {
        return $this;
    }
    
        /**
         * setItems method
         *
         * @param array $items = null
         * @return void
         */
public function setItems(array $items = null)
    {
        return $this; // Set variable value
    }
    
        /**
         * _initSelect method
         * @return void
         */
protected function _initSelect()
    {
        $this->addFilterToMap('erp_sync_approved_on', 'main_table.erp_sync_approved_on');
        $this->addFilterToMap('erp_sync_updated_on', 'main_table.erp_sync_updated_on');
        $this->addFilterToMap('erp_record_changed_on', 'main_table.erp_record_changed_on');
        parent::_initSelect();
        $this->joinAdvancedCustomerEntityTable();
        $this->joinCustomerTable();
        $this->joinDirectoryCountryRegionTable();
        return $this;
    }
}
