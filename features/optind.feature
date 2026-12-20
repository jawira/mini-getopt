Feature: Index where option parsing stopped
  In order to read arguments that are not options
  As a developer using mini-getopt
  I need getopt() to give the index where parsing stopped

  Scenario:
    Given I have the command "php resources/optind.php --foo --bar --help"
    When I execute previous command
    Then I should have the following output:
    """
    optind: 4
    
    """

  Scenario: Optind without options
    Given I have the command "php resources/optind.php"
    When I execute previous command
    Then I should have the following output:
    """
    optind: 1

    """

  Scenario: Optind stops at the first non-option argument
    Given I have the command "php resources/optind.php --foo file.txt --bar"
    When I execute previous command
    Then I should have the following output:
    """
    optind: 2

    """

  Scenario: Optind skips double dash
    Given I have the command "php resources/optind.php -f -- --bar"
    When I execute previous command
    Then I should have the following output:
    """
    optind: 3

    """
