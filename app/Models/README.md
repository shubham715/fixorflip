# Models and Relationships Documentation

This document describes the models created for the database migrations and their relationships.

## Models Overview

### 1. Category
- **Table**: `categories`
- **Purpose**: Categories for organizing different types of devices/brands
- **Relationships**: 
  - `hasMany(Brand::class)` - A category can have many brands

### 2. Brand  
- **Table**: `brands`
- **Purpose**: Brand companies within categories
- **Relationships**:
  - `belongsTo(Category::class)` - Each brand belongs to one category
  - `hasMany(BrandModel::class)` - A brand can have many models

### 3. BrandModel
- **Table**: `brand_models`
- **Purpose**: Different models/variants of a brand
- **Relationships**:
  - `belongsTo(Brand::class)` - Each model belongs to one brand
  - `hasMany(BrandModelsConfig::class)` - A model can have many configurations
  - `hasMany(BrandModelPrice::class)` - A model can have many pricing options

### 4. BrandModelsConfig
- **Table**: `brand_models_configs`
- **Purpose**: Configurable options for brand models
- **Relationships**:
  - `belongsTo(Brand::class)` - Each config belongs to one brand
  - `belongsTo(BrandModel::class)` - Each config belongs to one model
  - `hasMany(BrandModelsConfigOption::class)` - A config can have many options

### 5. BrandModelsConfigOption
- **Table**: `brand_models_config_options`
- **Purpose**: Individual options within configurations
- **Relationships**:
  - `belongsTo(Brand::class)` - Each option belongs to one brand
  - `belongsTo(BrandModel::class)` - Each option belongs to one model
  - `belongsTo(BrandModelsConfig::class)` - Each option belongs to one config

### 6. DeviceCondition
- **Table**: `device_conditions`
- **Purpose**: Different conditions a device can be in (e.g., new, used, damaged)
- **Relationships**:
  - `hasMany(BrandModelPrice::class)` - A condition can have many prices

### 7. BrandModelPrice
- **Table**: `brand_model_prices`
- **Purpose**: Pricing for different combinations of models, conditions, and options
- **Relationships**:
  - `belongsTo(Brand::class)` - Each price belongs to one brand
  - `belongsTo(BrandModel::class)` - Each price belongs to one model
  - `belongsTo(DeviceCondition::class)` - Each price belongs to one condition
  - `belongsTo(BrandModelsConfigOption::class, 'option1_id')` - First option
  - `belongsTo(BrandModelsConfigOption::class, 'option2_id')` - Second option
  - `belongsTo(BrandModelsConfigOption::class, 'option3_id')` - Third option
  - `belongsTo(BrandModelsConfigOption::class, 'option4_id')` - Fourth option
  - `belongsTo(BrandModelsConfigOption::class, 'option5_id')` - Fifth option
  - `belongsTo(BrandModelsConfigOption::class, 'option6_id')` - Sixth option
  - `belongsTo(BrandModelsConfigOption::class, 'option7_id')` - Seventh option

## Usage Examples

### Getting all brands for a category:
```php
$category = Category::find(1);
$brands = $category->brands;
```

### Getting all models for a brand:
```php
$brand = Brand::find(1);
$models = $brand->brandModels;
```

### Getting all configuration options for a model:
```php
$model = BrandModel::find(1);
$configs = $model->brandModelsConfigs;
```

### Getting all prices with conditions and options:
```php
$price = BrandModelPrice::with(['brand', 'brandModel', 'deviceCondition', 'option1', 'option2'])->find(1);
```

## File Locations
- `app/Models/Category.php`
- `app/Models/Brand.php` 
- `app/Models/BrandModel.php`
- `app/Models/BrandModelsConfig.php`
- `app/Models/BrandModelsConfigOption.php`
- `app/Models/DeviceCondition.php`
- `app/Models/BrandModelPrice.php`