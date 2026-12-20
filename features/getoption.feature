Feature: Reading a single option
  In order to read one option
  As a developer using mini-getopt
  I need getOption() to return the value of an option given by its short or long name

  Scenario: No option given
    Given I have the command "php resources/getoption.php"
    When I execute previous command
    Then I should have the following output:
    """
    format: NULL
    retry: NULL
    q: NULL
    verbose: NULL
    version: NULL

    """

  Scenario: Option given with its short name
    Given I have the command "php resources/getoption.php -f xml"
    When I execute previous command
    Then I should have the following output:
    """
    format: 'xml'
    retry: NULL
    q: NULL
    verbose: NULL
    version: NULL

    """

  Scenario: Option given with its long name
    Given I have the command "php resources/getoption.php --format=xml"
    When I execute previous command
    Then I should have the following output:
    """
    format: 'xml'
    retry: NULL
    q: NULL
    verbose: NULL
    version: NULL

    """

  Scenario: Short name has precedence over long name
    Given I have the command "php resources/getoption.php -f a --format=b"
    When I execute previous command
    Then I should have the following output:
    """
    format: 'a'
    retry: NULL
    q: NULL
    verbose: NULL
    version: NULL

    """

  Scenario: Options without value, optional value and short-only or long-only options
    Given I have the command "php resources/getoption.php -r -qno -vv --version"
    When I execute previous command
    Then I should have the following output:
    """
    format: NULL
    retry: false
    q: 'no'
    verbose: array (
      0 => false,
      1 => false,
    )
    version: false

    """

  Scenario: Repeated option returns a list
    Given I have the command "php resources/getoption.php -f a -f b"
    When I execute previous command
    Then I should have the following output:
    """
    format: array (
      0 => 'a',
      1 => 'b',
    )
    retry: NULL
    q: NULL
    verbose: NULL
    version: NULL

    """
