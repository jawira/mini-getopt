[![jawira/mini-getopt](https://opengraph.githubassets.com/1/jawira/mini-getopt)](https://github.com/jawira/mini-getopt)

Mini Getopt (a getopt wrapper)
==============================

Very simple wrapper for `getopt()` function.

[![Latest Stable Version](http://poser.pugx.org/jawira/mini-getopt/v)](https://packagist.org/packages/jawira/mini-getopt)
[![Total Downloads](http://poser.pugx.org/jawira/mini-getopt/downloads)](https://packagist.org/packages/jawira/mini-getopt)
[![Latest Unstable Version](http://poser.pugx.org/jawira/mini-getopt/v/unstable)](https://packagist.org/packages/jawira/mini-getopt)
[![License](http://poser.pugx.org/jawira/mini-getopt/license)](https://packagist.org/packages/jawira/mini-getopt)
[![PHP Version Require](http://poser.pugx.org/jawira/mini-getopt/require/php)](https://packagist.org/packages/jawira/mini-getopt)

How to install
--------------

```shell
composer require jawira/mini-getopt
```

Usage
-----

Using `mini-getopt` takes three steps:

1. Create a `\Jawira\MiniGetopt\MiniGetopt` object.
2. Declare the options your command accepts.
3. Read the values passed by the user, or generate the documentation of your
   command.

`mini-getopt` is a wrapper: values are read with PHP's [`getopt()`][getopt]
function, so they are returned in the same format.

### Declare options

There are three kinds of options, one method for each kind:

| Method          | The option…                       | Example                  |
|-----------------|-----------------------------------|--------------------------|
| `addRequired()` | must be followed by a value       | `-f png`, `--format=png` |
| `addOptional()` | may be followed by a value        | `-r`, `-r3`, `--retry=3` |
| `addNoValue()`  | never takes a value (it's a flag) | `-v`, `--verbose`        |

The methods take these arguments:

| Argument      | Description                                                                                             |
|---------------|---------------------------------------------------------------------------------------------------------|
| `shortOption` | One letter or digit, used as `-f`.                                                                      |
| `longOption`  | Two or more letters or digits, used as `--format`.                                                      |
| `description` | Text displayed in the documentation.                                                                    |
| `placeholder` | Name of the value displayed in the documentation, `value` by default. Not available for `addNoValue()`. |

You must give a short option, a long option, or both. Only letters and digits
are allowed, so `--dry-run` or `--dry_run` are invalid. An invalid option
throws a `\Jawira\MiniGetopt\MiniGetoptException`.

The methods can be chained:

```php
$mg = new \Jawira\MiniGetopt\MiniGetopt();
$mg->addRequired(shortOption: 'f', longOption: 'format', description: 'Format to export', placeholder: 'png|gif|svg')
   ->addOptional(shortOption: 'r', longOption: 'retry', description: 'Retry on error', placeholder: 'count')
   ->addOptional(shortOption: 'q', description: 'Quiet mode', placeholder: 'yes|no')  // short option only
   ->addNoValue(shortOption: 'v', longOption: 'verbose', description: 'Display verbose messages')
   ->addNoValue(longOption: 'version', description: 'Show version');                 // long option only
```

The examples below use these options in a file named `example.php`.

### Read all options with `getopt()`

`getopt()` returns an array with the options given by the user:

```php
var_export($mg->getopt());
```

- The key is the option name, as typed by the user (short or long).
- The value is a `string` when a value is given, `false` when there is no
  value.
- An option given several times returns a list of values.
- Options that were not declared are ignored.

```console
$ php example.php
array (
)

$ php example.php -f png
array (
  'f' => 'png',
)

$ php example.php --format=gif -r -v
array (
  'format' => 'gif',
  'r' => false,
  'v' => false,
)

$ php example.php -f svg -r3 -qno
array (
  'f' => 'svg',
  'r' => '3',
  'q' => 'no',
)

$ php example.php --retry -vvv
array (
  'retry' => false,
  'v' => 
  array (
    0 => false,
    1 => false,
    2 => false,
  ),
)

$ php example.php --version=banana --unknown
array (
  'version' => false,
)
```

> [!NOTE]
> An optional value must be attached to its option: `-r3` or `--retry=3`. With
> `-r 3`, the value `3` is not read.

### Read one option with `getOption()`

`getOption()` returns the value of a single option. Give both its short and
long names, so the value is found whichever name the user typed:

```php
$format = $mg->getOption('f', 'format');
$verbose = $mg->getOption('v', 'verbose');
```

It returns:

- `null` when the option is absent,
- `false` when the option has no value,
- a `string` with the value,
- a list when the option is given several times.

If the user gives both names, the short one is used.

```console
$ php example.php -f png        # $format is 'png', $verbose is null
$ php example.php --format=gif  # $format is 'gif', $verbose is null
$ php example.php -vv           # $format is null,  $verbose is [false, false]
```

### Read remaining arguments with `$optind`

Parsing stops at the first argument that is not an option, or after `--`. Pass
a variable to `getopt()` to get the index where parsing stopped, then use it
to read the remaining arguments from `$argv`:

```php
$optind = null;
$options = $mg->getopt($optind);
$files = array_slice($argv, $optind);
```

```console
$ php example.php -f png -v image1.bmp image2.bmp
```

Here `$optind` is `4` and `$files` is `['image1.bmp', 'image2.bmp']`.

### Generate documentation with `doc()`

`doc()` builds the help text of your command from the declared options. Both
arguments are optional:

- a description of the command,
- a list of usage examples.

```php
echo $mg->doc(
    'Export images to another format.',
    ['example.php -f <format> [options]', 'example.php --version']
);
```

```console
$ php example.php
Export images to another format.

Usage:
  example.php -f <format> [options]
  example.php --version

Options:
  -f --format=<png|gif|svg>  Format to export
  -r --retry=[count]         Retry on error
  -q=[yes|no]                Quiet mode
  -v --verbose               Display verbose messages
     --version               Show version

```

In the documentation, a required value is shown as `<value>` and an optional
value as `[value]`.

Contributing
------------

If you liked this project, ⭐ star it on [GitHub][].

License
-------

This library is licensed under the [MIT license](LICENSE.md).


***

Packages from jawira
--------------------

<dl>

<dt>
    <a href="https://packagist.org/packages/jawira/emoji-catalog">jawira/emoji-catalog
    <img alt="GitHub stars" src="https://badgen.net/github/stars/jawira/emoji-catalog?icon=github"/></a>
</dt>
<dd>Get access to +3000 emojis as class constants.</dd>

<dt>
    <a href="https://packagist.org/packages/jawira/plantuml-encoding"> jawira/plantuml-encoding
    <img alt="GitHub stars" src="https://badgen.net/github/stars/jawira/plantuml-encoding?icon=github"/></a>
</dt>
<dd>PlantUML encoding functions.</dd>

<dt>
    <a href="https://packagist.org/packages/jawira/case-converter">jawira/case-converter 
    <img alt="GitHub stars" src="https://badgen.net/github/stars/jawira/case-converter?icon=github"/></a>
</dt>
<dd>Convert strings between 13 naming conventions: Snake case, Camel case,
  Pascal case, Kebab case, Ada case, Train case, Cobol case, Macro case,
  Upper case, Lower case, Sentence case, Title case and Dot notation.
</dd>

<dt><a href="https://packagist.org/packages/jawira/">more...</a></dt>
</dl>

[Github]: https://github.com/jawira/mini-getopt
[getopt]: https://www.php.net/manual/en/function.getopt.php
