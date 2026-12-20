Feature: Generating documentation
  In order to explain how to use a command
  As a developer using mini-getopt
  I need doc() to generate the command documentation

  Scenario:
    Given I have the command "php resources/doc.php"
    When I execute previous command
    Then I should have the following output:
    """
    Usage:
      test -r=demo
      test --optional --novalue
      test -n
    
    Options:
      -r --required=<value>  This is a required option
      -o --optional=[value]  This is an optional option
      -n --novalue           This has no value
    
    ********************
    This is a test command.
    
    Options:
      -r --required=<value>  This is a required option
      -o --optional=[value]  This is an optional option
      -n --novalue           This has no value
    
    ********************
    Options:
      -r --required=<value>  This is a required option
      -o --optional=[value]  This is an optional option
      -n --novalue           This has no value
    
    
    """
