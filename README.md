# Company Module

## Overview
The Company module provides B2B company management functionality for Magento 2, enabling businesses to manage multiple companies, users, and hierarchical structures within a single Magento installation.

## Features
- Company account management
- User hierarchy and roles
- Company-specific pricing
- B2B customer management
- Company credit limits
- Approval workflows

## Installation
1. Copy the module files to your Magento installation
2. Run `php bin/magento module:enable Company`
3. Run `php bin/magento setup:upgrade`
4. Run `php bin/magento setup:di:compile`
5. Run `php bin/magento setup:static-content:deploy`

## Configuration
Navigate to **Admin Panel > Stores > Configuration > Company** to configure module settings.

## Usage
1. Go to **Admin Panel > Customers > Companies**
2. Create and manage company accounts
3. Assign users to companies
4. Configure company-specific settings
5. Set up approval workflows

## Features
- Create and manage company entities
- Assign multiple users to companies
- Set company-specific pricing and discounts
- Configure credit limits and payment terms
- Implement approval workflows for orders
- Company-specific catalog visibility

## B2B Features
- Company hierarchy management
- Role-based access control
- Company-specific shipping methods
- Custom payment terms
- Bulk order management
- Company-specific promotions

## Support
For support and questions, please contact the development team.

## Version
Current version: 1.0.0

## Compatibility
- Magento 2.4.x
- PHP 8.1+ 