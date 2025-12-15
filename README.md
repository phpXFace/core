phpXFace
========

phpXFace is a microservice/application framework written in PHP. It serves two primary purposes:
- It can be used purely as an API framework exposing a REST interface.
- Or as a richer application framework using a built-in, component‑based UI inspired by Android and JavaFX.

The aim of this framework is to build SaaS applications quickly by utilising a component and
injection construct. It supports a plugin/module architecture so larger web applications can be
composed without losing focus — teams can work on a single sub‑app and later add it to the main app.
Composer manages the packages of each web application.

The framework is designed to scale horizontally and to handle high traffic, especially with nginx and HHVM/PHP‑FPM.


History
-------

phpXFace started in 2013 as a personal side project to explore building an annotation‑based micro API framework for PHP. The goal was to make API‑first development simple and fast while experimenting with design patterns, performance tuning, and profiling techniques.

By 2013–2014 the framework was functional and used to validate ideas like:
- Annotation‑driven controllers and dependency injection
- An XML‑based UI/component model inspired by Android and JavaFX
- Modular, plugin‑oriented application structure for larger SaaS projects

Although the core worked at the time, the project remained largely untouched for years. In the meantime, several actively maintained frameworks emerged with similar concepts and broader ecosystems. That evolution reinforced the original learning purpose of phpXFace: to understand frameworks from the inside out and gain hands‑on experience with architecture, performance, and tooling.

Today the project is published openly for anyone curious about these ideas. Feel free to read the code, experiment, fork it, or adapt parts of it to your own needs. Contributions and issue reports are welcome.


Key Features
------------
- Annotation‑driven DI and controller hooks
- XML‑based UI definition (component tree → PHP objects)
- Modular structure suitable for multi‑module SaaS
- REST routing and view routing via a Front Controller
- Resource bundles and configuration overlay (system/app level)
- Simple caching toggles and IO minimisation for configs


Requirements
------------
- PHP (legacy codebase; originally targeted PHP 5.x). Modern PHP may work but is not guaranteed.
- ext‑openssl (required)
- Composer
- Web server (nginx/Apache) and PHP‑FPM/CLI; HHVM was supported historically

Note: This project is educational/experimental and not actively maintained for modern PHP.


Installation
------------
1. Install dependencies with Composer:

   ```bash
   composer install
   ```

2. Ensure your autoloader is required from your `index.php`:

   ```php
   $composerAutoloader = __DIR__ . "/../vendor/autoload.php";
   if ($composerAutoloader && is_file($composerAutoloader) && is_readable($composerAutoloader)) {
       require_once $composerAutoloader;
   } else {
       throw new RuntimeException('Please run: "composer install" to install dependencies.');
   }
   ```


Quick Start
-----------
Minimal front controller (`public/index.php`):

```php
$composerAutoloader = __DIR__ . '/../vendor/autoload.php';
if ($composerAutoloader && is_file($composerAutoloader) && is_readable($composerAutoloader)) {
    require_once $composerAutoloader;
} else {
    throw new RuntimeException('Please run: "composer install" to install dependencies.');
}

$bootstrap = new \phpXFace\core\lib\bootstrap\Bootstrap();
$bootstrap->registerApplications(__DIR__ . '/../config/applications.ini');

$frontController = new \phpXFace\core\lib\FrontController();
$frontController->run();

exit(0);
```

Example `config/applications.ini` (paths are examples):

```
[applications]
main[] = "myapp"

[application:myapp]
root = "/var/www/myapp"
routes = "/var/www/myapp/config/routes.json"
properties[] = "/var/www/myapp/config/project.ini"
```

Then point your web server’s document root to `public/` and visit a defined route (see Routing below).


The Concept
-----------

An XML file is the starting point and not a controller. The XML contains nested elements
similar to HTML, but each element in the XML represents a component. For every component
there is a corresponding PHP class. The XML also knows which controller to use.

phpXFace will marshal the XML file into a component object tree. After that, it will
invoke the controller (if applicable) which can contain hooks. Every element/component
in the XML can have an identifier. If such a component has an identifier, phpXFace will hold
a reference to the component object with that identifier. Those references can be injected
into the controller fields that request them via annotations.


The view is based on an custom XML User Interface Language markup:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<Phpxface environment="Development" lang="en-GB" release="0.0.1" xmlns:pxf="http://www.w3.org/2001/XMLSchema-instance" pxf:schemaLocation="">
    <Viewport controller="phpXFace\development\Controller">
        <BorderPane>
            <center>
                <Pane id="infoLoader">
                    <Text id="anotherText"/>
                    <Include source="sample/test123.xml"/>
                </Pane>
            </center>
        </BorderPane>
    </Viewport>
</Phpxface>
```

Every node with a given unique identifier can be injected into a controller as a component object:

```php
<?php
namespace phpXFace\development;

use phpXFace\core\lib\annotations\PXF as PXF;
use phpXFace\core\lib\annotations\PXF_Event as PXF_Event;
use phpXFace\core\lib\collection\Map;
use phpXFace\core\lib\application\Application;
use phpXFace\core\lib\delegate\PXFController;
use phpXFace\core\ui\viewport\layout\Pane;
use phpXFace\core\ui\viewport\shape\Text;
use myProject\module\model\ParamObject;

class Controller extends Application implements PXFController{

    /**
     * @PXF("infoLoader")
     * @var Pane
     */
    private $infoLoader = null;

    /**
     * Resources such as labels (e.g. i18n)
     * @var Map
     */
    private $resourceBundle = null;

    /**
     * @PXF("anotherText")
     * @var Text
     */
    private $anotherText = null;

    /**
     * The init method acts as a constructor
     */
    public function init() {
        $this->infoLoader->getProperties()->addClass("infoIcon");
        $this->addPane();
        $this->anotherText->setText("Hello");
    }

    /**
     * @PXF_Event("module/controller/action")
     * @param ParamObject $params POST & GET Parameters
     */
    public function handleButtonAction( ParamObject $params ){
        $this->anotherText->setText( $params->getId() );
    }

    /**
     * Add a new Pane to the existing component object
     */
    private function addPane(){
        $pane = new Pane();
        $pane->getProperties()->addClass("test123");
        $this->infoLoader->add( $pane );
    }

}

?>

```

Front Controller
================

PhpXFace provides a front controller in a separate package. The front controller has two
different kind of dispatchers. One for REST calls and one for "view" calls. The REST calls
are routed directly to a service. REST routes having a prefix of '/rest' or '/api'.

Set-up your entry point index.php:

```php
$composerAutoloader = __DIR__."/../vendor/autoload.php";
if ( $composerAutoloader && is_file( $composerAutoloader ) && is_readable( $composerAutoloader ) ) {
	require_once $composerAutoloader;
} else {
	throw new RuntimeException( 'Please run: "composer install" to install dependencies.' );
}

$bootstrap = new \phpXFace\core\lib\bootstrap\Bootstrap();
$bootstrap->registerApplications( __DIR__ . '/../config/applications.ini' );

$frontController = new \phpXFace\core\lib\FrontController();
$frontController->run();

exit( 0 );
```

URL Routing
===========

URL routes are defined in a JSON file under the `{ "routes": { } }` section.

Example

```json
{
  "routes": {
    "main": "myapp/platform/main/views/main.xml",
    "customers": {
      "_path": "myapp/platform/customer/views/customer.xml",
      "{token}": "myapp/platform/customer/views/customer_details.xml"
    }
  }
}
```

Would represent for example:

```
http://localhost/main
http://localhost/customer
http://localhost/customer/123456789
```

Calling with REST:

```json
{
  "services": {
    "api": {
      "v1": {
        "vat": "myapp\\platform\\vat\\services\\Vat",
        "packages": {
          "_path": "myapp\\platform\\package\\services\\PackageService",
          "allocation": {
            "_path": "myapp\\platform\\package\\services\\PackageService",
            "reseller": {
              "{reseller}": "myapp\\platform\\package\\services\\PackageService"
            }
          },
          "{token}": {
            "_path": "myapp\\platform\\package\\services\\PackageService",
            "feature_toggles": "myapp\\platform\\package\\services\\FeatureToggleService"
          }
        }
      }
    }
  }
}
```

Would represent for example:

```
http://localhost/api/v1/vat
http://localhost/api/v1/packages
http://localhost/api/v1/packages/allocation
http://localhost/api/v1/packages/allocation/reseller/123456789
http://localhost/api/v1/packages/123456789
http://localhost/api/v1/packages/123456789/feature_toggles
```


Config Properties
=================

Every project has its config folder where all relevant properties are set or overwriting 
other settings. The file name of the property file is not critical but the sections inside 
the property file. All config files are loaded automatically and accessible through the 
dependency injection (see below on how to access them).

Here are some:

**[system_property_map]** - These are the system level property settings. Those can be overwritten by your application.

**[application_property_map]** - These are the application level property settings. There can be more than one, but they are going to be in their specific context under the applications namespace.

**[components]** - Register your own custom components.

**[stylesheets]** - List your style sheets to be loaded

**[javascripts]** - List your javascript files to be loaded.


**NOTE:** All configs are cached to keep the IO to a minimum.


How to access properties
------------------------

phpXFace has its own implementation of an annotation driven dependency injection process.


In your property.ini file for example:

```
[system_property_map]
pxf.cache.enabled = false

[application_property_map]
app.stockwatch.currencies[] = "GBR"
app.stockwatch.currencies[] = "EUR"
app.stockwatch.currencies[] = "USD"

```

In your application model:

```php
use phpXFace\core\lib\annotations\PXF_Property as PXF_Property;
use phpXFace\core\lib\di\Injector;

class MyAppModel extends Injector implements IMyAppModel{

    /**
	 * @PXF_Property("pxf.cache.enabled")
	 * @var boolean
	 */
	private $isCacheEnabled = null;

	/**
	 * @PXF_Property("app.stockwatch.currencies")
	 * @var array
	 */
	private $currencies = null;

	public function myModel(){
	    if( $this->isCacheEnabled ){
	        //do something
	    }
	}

	public function getCurrencies(){
	    return $this->currencies;
	}
}

```

Injections
==========

Type of injections:

```
#!php

@PXF("") // Injects a component object from a given identfier
@PXF_DI("") // Injects an object (e.g. model etc.)
@PXF_Property("") // Injects a property value by the given property name
@PXF_Context("") // switch context to access properties from a different config 
@PXF_Event("") // listen to a routing event and trigger the method
@PXF_GET("") //indicates a GET request listener on a specific route
@PXF_POST("") //indicates a POST request listener on a specific route
@PXF_PUT("") //indicates a PUT request listener on a specific route
@PXF_DELETE("") //indicates a DELETE request listener on a specific route
@PXF_SCOPE("") //add a scope to a service or controller method 
@PXF_ENV("") // Injects an environment variable value by the given property name
```

Custom Components
=================

Your custom components must extend either the AbstractComposite or AbstractComponent class. 
Once done you simply put the "Element" name and the class name including the namespace in 
your property file under the **[components]** section.

Example:

```
[components]
Sneak = "\\app\\lib\\components\\Sneak"
```


Inheriting Views
================

You can include other views into an existing view. Every view might have its own controller. 
A controller can only access child components and cannot break out to a parent component. 
But this also means that a root component controller could access all child components 
including those inherited.

```php
<Pane id="infoLoader"/>
    <Include source="sample/header.xml"/>
    <Include source="sample/menu.xml"/>
    <Include source="sample/sidebar.xml"/>
</Pane>
```

Caching
=======
APC caching for component object tree's is implemented. Inherited views will be cached 
separately to keep the object size low and have them decoupled.

Testing
=======
This repository includes a set of unit tests under `tests/`.

Prerequisites:
- Ensure dependencies are installed (`composer install`).
- Install PHPUnit (globally or as a dev dependency in a parent project).

Typical commands:
- If you have a global PHPUnit:
  ```bash
  phpunit --bootstrap vendor/autoload.php tests
  ```
- Or, if PHPUnit is available as `./vendor/bin/phpunit` in your environment:
  ```bash
  ./vendor/bin/phpunit --bootstrap vendor/autoload.php tests
  ```

Notes:
- Example base test class can be found at `tests/src/phpunit/PhpxfacePHPUnitTestClass.php`.
- Some tests expect configuration files under `tests/src/testConfigs`.

Deployment
==========
Works with:

apache + mod_php + php5.4 : ok

apache + php5.4 + fpm : ok

nginx + hhvm + fastcgi: ok

With nginx + hhvm + fastcgi on a (Dell XPS 13 Haswell Developer Edition) 1 core, 1024 ram 
ubuntu VM it renders 100 000 elements in approx. 300ms

Components
==========

### Layouts

- Pane
- Panel
- BorderPane
- GridPane
- FlowPane
- HBox
- VBox
- StackPane
- TabPane
- Accordion

### Controls

- Button
- Checkbox
- Radiobox
- ComboBox
- Dialog
- FormGroup
- Hyperlink
- Label
- ScrollPane
- SplitPane
- ListView
- ListItem
- TextField
- Menu
- MenuBar
- MenuItem
- MenuGroup
- Breadcrumb
- DropdownMenu

### Shape

- Text
- Alert
- Badge
- Divider
- Icon
- Label
- PageHeader
- Heading
- Abbreviation
- DescriptionList
- HelpBlock
- Image
- Paragraph
- Timeline

### Table


Composer Install
=================
```json
{
    "require": {
        "phpxface/core": "dev-develop"
    }
}
```


Project Status
==============
This is an experimental/educational project originally built in 2013–2014 and later published for reference. It is not actively maintained for modern PHP versions. Expect legacy patterns and APIs.


Contributing
============
Contributions are welcome for documentation improvements, examples, or small fixes. For larger changes, please open an issue to discuss your proposal first. When submitting a PR, include clear steps to reproduce and tests when possible.


License
=======
MIT License. See the `composer.json` metadata. If a `LICENSE` file is missing, the project is still intended to be licensed under MIT.
