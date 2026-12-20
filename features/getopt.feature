Feature: Reading all options with getopt()
  In order to read options
  As a user executing a cli command
  We need to read options passed by user

  Scenario: Using invalid options
    Given I have the command "php resources/getopt.php --option --not-require"
    When I execute previous command
    Then I should have the following output:
    """
    array (
    )
    """

  Scenario: calling a short option with required value
    Given I have the command "php resources/getopt.php -f xml"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'f' => 'xml',
    )
    """

  Scenario: calling a one long option and two shorts options
    Given I have the command "php resources/getopt.php --format=xml -r -v"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'format' => 'xml',
      'r' => false,
      'v' => false,
    )
    """

  Scenario:
    Given I have the command "php resources/getopt.php -f=json -r=yes -v"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'f' => 'json',
      'r' => 'yes',
      'v' => false,
    )
    """

  Scenario:
    Given I have the command "php resources/getopt.php --retry -vvv"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'retry' => false,
      'v' => 
      array (
        0 => false,
        1 => false,
        2 => false,
      ),
    )
    """

  Scenario:
    Given I have the command "php resources/getopt.php --version=banana --invalid"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'version' => false,
    )
    """

  Scenario: Calling a command without options
    Given I have the command "php resources/getopt.php"
    When I execute previous command
    Then I should have the following output:
    """
    array (
    )
    """

  Scenario: Short option with required value glued to the option
    Given I have the command "php resources/getopt.php -fxml"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'f' => 'xml',
    )
    """

  Scenario: Short option with missing required value is ignored
    Given I have the command "php resources/getopt.php -f"
    When I execute previous command
    Then I should have the following output:
    """
    array (
    )
    """

  Scenario: Long option with required value separated by a space
    Given I have the command "php resources/getopt.php --format xml"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'format' => 'xml',
    )
    """

  Scenario: Optional value separated by a space is not read
    Given I have the command "php resources/getopt.php -r 5"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'r' => false,
    )
    """

  Scenario: Optional value glued to a short option
    Given I have the command "php resources/getopt.php -r5"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'r' => '5',
    )
    """

  Scenario: Optional value given to a long option
    Given I have the command "php resources/getopt.php --retry=3"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'retry' => '3',
    )
    """

  Scenario: Option that only has a short name
    Given I have the command "php resources/getopt.php -qyes"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'q' => 'yes',
    )
    """

  Scenario: Repeated option with required value
    Given I have the command "php resources/getopt.php -f a -f b"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'f' => 
      array (
        0 => 'a',
        1 => 'b',
      ),
    )
    """

  Scenario: Short and long names of the same option are reported separately
    Given I have the command "php resources/getopt.php -f a --format=b"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'f' => 'a',
      'format' => 'b',
    )
    """

  Scenario: Parsing stops at the first non-option argument
    Given I have the command "php resources/getopt.php -v file.txt -f xml"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'v' => false,
    )
    """

  Scenario: Parsing stops at double dash
    Given I have the command "php resources/getopt.php -v -- -f xml"
    When I execute previous command
    Then I should have the following output:
    """
    array (
      'v' => false,
    )
    """
