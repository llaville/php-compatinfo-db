<!-- markdownlint-disable MD013 -->
# About

Main goal of this project is to provide a standalone database that references all functions, constants, classes,
interfaces on PHP standard distribution and about 100 extensions.

This database is currently only support by its initial project [php-compatinfo](https://github.com/llaville/php-compatinfo)

## Features

* a Symfony console application to handle data (json files) of the SQL database is provided on CLI API

More than 100 extensions (PHP standard distribution, but also PECL) are currently support :

* reference all functions
* reference all constants
* reference all classes
* reference all classes constants
* reference all interfaces
* reference all methods
* reference all ini entries
* reference all releases

## Usage

> Learn more about different usages with console, Docker and programmatically.

See [Getting-Started's Guide](usage/README.md) to know how to use it.

## Installation

> Learn how to install `CompatInfoDB` application in different way.

See [Installation Guide](installation.md)

## Architecture

> As a developer you want to learn more about CompatInfoDB architecture.

See [Architecture's Guide](architecture/README.md)

## Dependencies


```mermaid
graph LR;
    bartlett__php_compatinfo_db == "8.3 - 8.6" ==> PHP;
    bartlett__php_compatinfo_db-->ext_json;
    bartlett__php_compatinfo_db-->ext_pcre;
    bartlett__php_compatinfo_db-->ext_pdo;
    bartlett__php_compatinfo_db-->ext_phar;
    bartlett__php_compatinfo_db-->ext_spl;
    boundwize__jsonrecast-->|"^8.2"|PHP;
    bartlett__php_compatinfo_db == "^1.0" ==> boundwize__jsonrecast;
    bartlett__php_compatinfo_db == "^2.0" ==> composer_runtime_api;
    composer__semver-->|"^5.3.2 || ^7.0 || ^8.0"|PHP;
    bartlett__php_compatinfo_db == "^3.0" ==> composer__semver;
    doctrine__orm-->|"^2"|composer_runtime_api;
    doctrine__deprecations-->|"^7.4 || ^8.0"|PHP;
    doctrine__collections-->|"^1"|doctrine__deprecations;
    doctrine__collections-->|"^8.1"|PHP;
    symfony__polyfill_php84-->|">=7.2"|PHP;
    doctrine__collections-->|"^1.30"|symfony__polyfill_php84;
    doctrine__orm-->|"^2.2 || ^3.1"|doctrine__collections;
    doctrine__dbal-->|"^1.1.5"|doctrine__deprecations;
    doctrine__dbal-->|"^8.2"|PHP;
    psr__cache-->|">=8.0.0"|PHP;
    doctrine__dbal-->|"^1|^2|^3"|psr__cache;
    psr__log-->|">=8.0.0"|PHP;
    doctrine__dbal-->|"^1|^2|^3"|psr__log;
    doctrine__orm-->|"^3.8.2 || ^4"|doctrine__dbal;
    doctrine__orm-->|"^0.5.3 || ^1"|doctrine__deprecations;
    doctrine__event_manager-->|"^8.1"|PHP;
    doctrine__orm-->|"^2.1.1"|doctrine__event_manager;
    doctrine__inflector-->|"^7.2 || ^8.0"|PHP;
    doctrine__orm-->|"^1.4 || ^2.0"|doctrine__inflector;
    doctrine__instantiator-->|"^8.1"|PHP;
    doctrine__orm-->|"^1.3 || ^2"|doctrine__instantiator;
    doctrine__lexer-->|"^8.1"|PHP;
    doctrine__orm-->|"^3"|doctrine__lexer;
    doctrine__persistence-->|"^1"|doctrine__deprecations;
    doctrine__persistence-->|"^1 || ^2"|doctrine__event_manager;
    doctrine__persistence-->|"^8.1"|PHP;
    doctrine__persistence-->|"^1.0 || ^2.0 || ^3.0"|psr__cache;
    doctrine__orm-->|"^3.3.1 || ^4"|doctrine__persistence;
    doctrine__orm-->ext_ctype;
    doctrine__orm-->|"^8.1"|PHP;
    doctrine__orm-->|"^1 || ^2 || ^3"|psr__cache;
    symfony__console-->|">=8.2"|PHP;
    symfony__deprecation_contracts-->|">=8.1"|PHP;
    symfony__console-->|"^2.5|^3"|symfony__deprecation_contracts;
    symfony__polyfill_mbstring-->ext_iconv;
    symfony__polyfill_mbstring-->|">=7.2"|PHP;
    symfony__console-->|"~1.0"|symfony__polyfill_mbstring;
    symfony__service_contracts-->|">=8.1"|PHP;
    psr__container-->|">=7.4.0"|PHP;
    symfony__service_contracts-->|"^1.1|^2.0"|psr__container;
    symfony__service_contracts-->|"^2.5|^3"|symfony__deprecation_contracts;
    symfony__console-->|"^2.5|^3"|symfony__service_contracts;
    symfony__string-->|">=8.2"|PHP;
    symfony__string-->|"^2.5|^3.0"|symfony__deprecation_contracts;
    symfony__polyfill_ctype-->|">=7.2"|PHP;
    symfony__string-->|"~1.8"|symfony__polyfill_ctype;
    symfony__polyfill_intl_g_rapheme-->|">=7.2"|PHP;
    symfony__string-->|"~1.33"|symfony__polyfill_intl_g_rapheme;
    symfony__polyfill_intl_normalizer-->|">=7.2"|PHP;
    symfony__string-->|"~1.0"|symfony__polyfill_intl_normalizer;
    symfony__string-->|"~1.0"|symfony__polyfill_mbstring;
    symfony__console-->|"^7.2|^8.0"|symfony__string;
    doctrine__orm-->|"^5.4 || ^6.0 || ^7.0 || ^8.0"|symfony__console;
    symfony__polyfill_php86-->|">=7.2"|PHP;
    doctrine__orm-->|"^1.37"|symfony__polyfill_php86;
    symfony__var_exporter-->|">=8.2"|PHP;
    symfony__var_exporter-->|"^2.5|^3"|symfony__deprecation_contracts;
    doctrine__orm-->|"^6.3.9 || ^7.0 || ^8.0"|symfony__var_exporter;
    bartlett__php_compatinfo_db == "^3.5" ==> doctrine__orm;
    bartlett__php_compatinfo_db == "^4.0" ==> doctrine__dbal;
    bartlett__php_compatinfo_db == "^3.0" ==> psr__log;
    symfony__cache-->|">=8.2"|PHP;
    symfony__cache-->|"^2.0|^3.0"|psr__cache;
    symfony__cache-->|"^1.1|^2|^3"|psr__log;
    symfony__cache_contracts-->|">=8.1"|PHP;
    symfony__cache_contracts-->|"^3.0"|psr__cache;
    symfony__cache-->|"^3.6"|symfony__cache_contracts;
    symfony__cache-->|"^2.5|^3"|symfony__deprecation_contracts;
    symfony__cache-->|"^2.5|^3"|symfony__service_contracts;
    symfony__cache-->|"^6.4|^7.0|^8.0"|symfony__var_exporter;
    bartlett__php_compatinfo_db == "^7.4 || ^8.0" ==> symfony__cache;
    symfony__config-->|">=8.2"|PHP;
    symfony__config-->|"^2.5|^3"|symfony__deprecation_contracts;
    symfony__filesystem-->|">=8.2"|PHP;
    symfony__filesystem-->|"~1.8"|symfony__polyfill_ctype;
    symfony__filesystem-->|"~1.8"|symfony__polyfill_mbstring;
    symfony__config-->|"^7.1|^8.0"|symfony__filesystem;
    symfony__config-->|"~1.8"|symfony__polyfill_ctype;
    bartlett__php_compatinfo_db == "^7.4 || ^8.0" ==> symfony__config;
    bartlett__php_compatinfo_db == "^7.4 || ^8.0" ==> symfony__console;
    symfony__dependency_injection-->|">=8.2"|PHP;
    symfony__dependency_injection-->|"^1.1|^2.0"|psr__container;
    symfony__dependency_injection-->|"^2.5|^3"|symfony__deprecation_contracts;
    symfony__dependency_injection-->|"^3.6"|symfony__service_contracts;
    symfony__dependency_injection-->|"^6.4.20|^7.2.5|^8.0"|symfony__var_exporter;
    bartlett__php_compatinfo_db == "^7.4 || ^8.0" ==> symfony__dependency_injection;
    symfony__event_dispatcher-->|">=8.2"|PHP;
    symfony__event_dispatcher_contracts-->|">=8.1"|PHP;
    psr__event_dispatcher-->|">=7.2.0"|PHP;
    symfony__event_dispatcher_contracts-->|"^1"|psr__event_dispatcher;
    symfony__event_dispatcher-->|"^2.5|^3"|symfony__event_dispatcher_contracts;
    bartlett__php_compatinfo_db == "^7.4 || ^8.0" ==> symfony__event_dispatcher;
    symfony__finder-->|">=8.2"|PHP;
    bartlett__php_compatinfo_db == "^7.4 || ^8.0" ==> symfony__finder;
    symfony__http_client-->|">=8.2"|PHP;
    symfony__http_client-->|"^1|^2|^3"|psr__log;
    symfony__http_client-->|"^2.5|^3"|symfony__deprecation_contracts;
    symfony__http_client_contracts-->|">=8.1"|PHP;
    symfony__http_client-->|"~3.4.4|^3.5.2"|symfony__http_client_contracts;
    symfony__polyfill_php83-->|">=7.2"|PHP;
    symfony__http_client-->|"^1.29"|symfony__polyfill_php83;
    symfony__http_client-->|"^2.5|^3"|symfony__service_contracts;
    bartlett__php_compatinfo_db == "^7.4 || ^8.0" ==> symfony__http_client;
    symfony__messenger-->|">=8.2"|PHP;
    symfony__messenger-->|"^1|^2|^3"|psr__log;
    symfony__clock-->|">=8.2"|PHP;
    psr__clock-->|"^7.0 || ^8.0"|PHP;
    symfony__clock-->|"^1.0"|psr__clock;
    symfony__clock-->|"^1.28"|symfony__polyfill_php83;
    symfony__messenger-->|"^6.4|^7.0|^8.0"|symfony__clock;
    symfony__messenger-->|"^2.5|^3"|symfony__deprecation_contracts;
    bartlett__php_compatinfo_db == "^7.4 || ^8.0" ==> symfony__messenger;
    bartlett__php_compatinfo_db == "^1.0" ==> symfony__polyfill_php84;
    symfony__process-->|">=8.2"|PHP;
    bartlett__php_compatinfo_db == "^7.4 || ^8.0" ==> symfony__process;
    symfony__requirements_checker-->|">=5.3.9"|PHP;
    bartlett__php_compatinfo_db == "^2.0" ==> symfony__requirements_checker;
    symfony__stopwatch-->|">=8.2"|PHP;
    symfony__stopwatch-->|"^2.5|^3"|symfony__service_contracts;
    bartlett__php_compatinfo_db == "^7.4 || ^8.0" ==> symfony__stopwatch;

    subgraph "Your Package"
        bartlett__php_compatinfo_db("bartlett/php-compatinfo-db");
    end
    subgraph "Required"
        boundwize__jsonrecast("boundwize/jsonrecast");
        composer_runtime_api(["* composer-runtime-api"]);
        composer__semver("composer/semver");
        doctrine__orm("doctrine/orm");
        doctrine__deprecations("doctrine/deprecations");
        doctrine__collections("doctrine/collections");
        symfony__polyfill_php84("symfony/polyfill-php84");
        doctrine__dbal("doctrine/dbal");
        psr__cache("psr/cache");
        psr__log("psr/log");
        doctrine__event_manager("doctrine/event-manager");
        doctrine__inflector("doctrine/inflector");
        doctrine__instantiator("doctrine/instantiator");
        doctrine__lexer("doctrine/lexer");
        doctrine__persistence("doctrine/persistence");
        symfony__console("symfony/console");
        symfony__deprecation_contracts("symfony/deprecation-contracts");
        symfony__polyfill_mbstring("symfony/polyfill-mbstring");
        symfony__service_contracts("symfony/service-contracts");
        psr__container("psr/container");
        symfony__string("symfony/string");
        symfony__polyfill_ctype("symfony/polyfill-ctype");
        symfony__polyfill_intl_g_rapheme("symfony/polyfill-intl-grapheme");
        symfony__polyfill_intl_normalizer("symfony/polyfill-intl-normalizer");
        symfony__polyfill_php86("symfony/polyfill-php86");
        symfony__var_exporter("symfony/var-exporter");
        symfony__cache("symfony/cache");
        symfony__cache_contracts("symfony/cache-contracts");
        symfony__config("symfony/config");
        symfony__filesystem("symfony/filesystem");
        symfony__dependency_injection("symfony/dependency-injection");
        symfony__event_dispatcher("symfony/event-dispatcher");
        symfony__event_dispatcher_contracts("symfony/event-dispatcher-contracts");
        psr__event_dispatcher("psr/event-dispatcher");
        symfony__finder("symfony/finder");
        symfony__http_client("symfony/http-client");
        symfony__http_client_contracts("symfony/http-client-contracts");
        symfony__polyfill_php83("symfony/polyfill-php83");
        symfony__messenger("symfony/messenger");
        symfony__clock("symfony/clock");
        psr__clock("psr/clock");
        symfony__process("symfony/process");
        symfony__requirements_checker("symfony/requirements-checker");
        symfony__stopwatch("symfony/stopwatch");
    end
    subgraph "PHP Platform"
        PHP("PHP");
        ext_json("ext-json");
        ext_pcre("ext-pcre");
        ext_pdo("ext-pdo");
        ext_phar("ext-phar");
        ext_spl("ext-spl");
        ext_ctype("ext-ctype");
        ext_iconv("ext-iconv");
    end
```
