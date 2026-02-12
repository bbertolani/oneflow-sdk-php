# PHP SDK for HP Site Flow #

## Installation instructions ##
 
### Requirements ###

- PHP 8.4 (2.0.0 and later)

### Composer ####

Add the following line into your composer.json require block

    "require": {
        ...
        "oneflow/php-sdk": "2.0.0"
    }
  
Or run this command in your terminal

    php composer.phar require oneflow/php-sdk:2.0.0

### Git ###
    
    git clone https://github.com/HPInc/oneflow-sdk-php <your-target-directory>
    
### Manually ###

Download the .zip file of this project and unzip it in the desire location. [Download the last zip here](https://github.com/HPInc/oneflow-sdk-php/archive/master.zip)

## Samples ##

You can find a lot of samples [here](samples).

## Testing ##

Run tests with:

    /opt/homebrew/opt/php@8.4/bin/php ./vendor/bin/phpunit --bootstrap ./vendor/autoload.php --testdox tests

For code coverage, install Xdebug and set:

    XDEBUG_MODE=coverage

## Static analysis ##

Run PHPStan with:

    /opt/homebrew/opt/php@8.4/bin/php ./vendor/bin/phpstan analyse --no-progress --memory-limit=512M
