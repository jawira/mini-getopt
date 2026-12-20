Feature: Generating documentation with custom placeholders
  In order to explain which values an option accepts
  As a developer using mini-getopt
  I need doc() to display custom placeholders, short-only and long-only options

  Scenario: Documentation with custom placeholders, short-only and long-only options
    Given I have the command "php resources/doc-placeholder.php"
    When I execute previous command
    Then I should have the following output:
    """
    Export images.

    Usage:
      export -f=png
      export --version

    Options:
      -f --format=<png|gif|svg>  Format to export
      -r --retry=[count]         Retry on error
      -q=[yes|no]                Quiet mode
      -v --verbose               Display verbose messages
         --version               Show version


    """
