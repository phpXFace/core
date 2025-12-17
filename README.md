<p align="center">
  <img src="logo.png" alt="phpXFace logo" width="160">
</p>

phpXFace
========

An annotation‑driven microservice/application framework for PHP. Use it as:

- A lightweight REST API framework, or
- A richer application framework with a component‑based UI inspired by Android and JavaFX (XML → PHP component tree).

This repository is published primarily for learning, experimentation, and historical reference. While the core works, it targets older PHP versions.
The project remained largely untouched for years. In the meantime, several actively maintained frameworks emerged with similar concepts and broader ecosystems. That evolution reinforced the original learning purpose of phpXFace to understand frameworks from the inside out and gain hands‑on experience with architecture, performance, and tooling.


Important maintenance notice:
- This project will not be maintained by the original author going forward due to its legacy status.
- There is no active maintenance or support. Community forks are welcome.

Contributions via PRs/issues are welcome in spirit, but they may not receive a response. See Project Status for details.


Project Status
--------------
- Origin: started as a personal side project in 2013 to explore annotations, DI, modular apps, and an XML‑driven UI.
- Today: published openly for anyone curious about these ideas. Expect legacy code and APIs.
- Maintenance: no longer maintained by the original author. Issues and PRs may not be reviewed or merged. Please consider forking if you need changes.


Key Features
------------
- Annotation‑driven dependency injection and controller hooks
- REST routing and view routing via a Front Controller
- XML‑based UI definition (component tree → PHP objects)
- Modular, plugin‑oriented structure suitable for multi‑module SaaS
- Resource bundles and configuration overlays (system/app level)
- Simple caching toggles and I/O minimisation for configs


Compatibility
-------------
- Original target: PHP 5.x era. Some parts may run on newer PHP versions, but this is not guaranteed.
- Required extensions: `ext-openssl`
- Runtime: CLI and web server (nginx/Apache) with PHP‑FPM; HHVM was supported historically
- Package manager: Composer

If you try newer PHP versions, feel free to share findings via issues/PRs for the benefit of others; responses are not guaranteed.


Getting Started
---------------
1) Install dependencies with Composer:

```bash
composer install
```

2) Create a minimal front controller at `public/index.php`:

```php
<?php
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

3) Define your applications in `config/applications.ini` (example paths):

```ini
[applications]
main[] = "myapp"

[application:myapp]
root = "/var/www/myapp"
routes = "/var/www/myapp/config/routes.json"
properties[] = "/var/www/myapp/config/project.ini"
```

4) Point your web server’s document root to `public/` and visit a defined route.


Deployment
----------
Works with:

apache + mod_php + php5.4 : ok

apache + php5.4 + fpm : ok

nginx + hhvm + fastcgi: ok

With nginx + hhvm + fastcgi on a (Dell XPS 13 Haswell Developer Edition) 1 core, 1024 ram
ubuntu VM it renders 100 000 elements in approx. 300ms

Routing Overview
----------------
Routes are defined in JSON by your application and consumed by the Front Controller. A typical route maps an HTTP method and path to a controller action (via annotations). For examples, search the source for controllers under `src/phpXFace` and tests under `tests/src/phpXFace`.

URL Routing
-----------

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

Would represent, for example:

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

Would represent, for example:

```
http://localhost/api/v1/vat
http://localhost/api/v1/packages
http://localhost/api/v1/packages/allocation
http://localhost/api/v1/packages/allocation/reseller/123456789
http://localhost/api/v1/packages/123456789
http://localhost/api/v1/packages/123456789/feature_toggles
```


XML UI Concept (Optional)
-------------------------
Beyond REST APIs, phpXFace supports a component‑based UI defined in XML. Each XML element corresponds to a PHP component class that is instantiated and composed into a tree (similar to Android layouts/JavaFX). This lets you:

- Describe views declaratively
- Bind resources and properties
- Compose reusable widgets/components

If you are building API‑only services, you can ignore the UI layer entirely.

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

Config Properties
-----------------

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
----------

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
-----------------

Your custom components must extend either the AbstractComposite or AbstractComponent class.
Once done you simply put the "Element" name and the class name including the namespace in
your property file under the **[components]** section.

Example:

```
[components]
Sneak = "\\app\\lib\\components\\Sneak"
```


Inheriting Views
----------------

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
-------
APC caching for component object tree's is implemented. Inherited views will be cached
separately to keep the object size low and have them decoupled.


Project Layout
--------------
- `src/phpXFace/core/lib/*` — core framework libraries (bootstrap, DI, routing, XML, etc.)
- `config/` — app registration/configuration examples (e.g., `applications.ini`)
- `tests/` — PHPUnit tests and sample development assets
- `vendor/` — Composer dependencies


Running Tests
-------------
The repository includes a legacy PHPUnit test setup. Depending on your environment and PHP version, some tests may require adjustments.

```bash
./vendor/bin/phpunit -c tests/src/phpunit
```

Tip: If tests fail on modern PHP versions, please open an issue with your PHP version and logs.


Contributing
------------
Note: This repository is not actively maintained by the original author. You are encouraged to fork the project and maintain changes independently. If you still prefer to open a PR, please understand it may not be reviewed.

If you submit contributions, please:

1) Open an issue first to discuss substantial changes (responses are not guaranteed).
2) Keep PRs focused and small where possible.
3) Match the existing coding style and structure.
4) Include tests when feasible, or describe manual verification steps.

For security‑related issues, please do not open a public issue. Instead, reach out privately (see Security below).


Security
--------
There is no active security response for this repository. Do not use this project for production workloads without performing your own security review.

If you still wish to report a vulnerability, you may open a minimal issue to request a contact channel, but a response is not guaranteed. Consider maintaining a private fork with your fixes.


Roadmap
-------
There is no official roadmap. Future direction is community‑owned via forks. Possible areas of exploration (if you decide to maintain a fork):

- Document examples for modern PHP versions
- Optional shims/polyfills for compatibility
- CI to exercise a small supported matrix

If you’d like to coordinate with others, you can open an issue, but engagement is not guaranteed.


License
-------
This project is open‑source software. See the `LICENSE` file for details.


Acknowledgements
----------------
This project was inspired by ideas from Android, JavaFX, and various PHP frameworks from the early 2010s. Thanks to everyone who explores, reports issues, and submits improvements.
