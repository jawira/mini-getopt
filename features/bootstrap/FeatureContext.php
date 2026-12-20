<?php declare(strict_types=1);

/** @noinspection PhpUnused */

use Behat\Behat\Context\Context;
use Behat\Gherkin\Node\PyStringNode;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;

/**
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2018-2026 Jawira Portugal
 */
class FeatureContext implements Context
{
    protected string $command;
    protected false|string|null $output;

    /**
     * @param string $myCommand Command to execute
     */
    #[Given('I have the command :myCommand')]
    public function iHaveTheCommand(string $myCommand): void
    {
        $this->command = $myCommand;
    }

    #[When('I execute previous command')]
    public function iExecutePreviousCommand(): void
    {
        $this->output = \shell_exec($this->command);
    }

    /**
     * @param PyStringNode $expected Expected output
     *
     * @throws Exception
     */
    #[Then('I should have the following output:')]
    public function iShouldHaveTheFollowingOutput(PyStringNode $expected): void
    {
        $expectedString = \strval($expected);
        $output = $this->output;

        if ($expectedString !== $output) {
            throw new Exception("Output don't match with expected string: ".PHP_EOL.\gettype($output));
        }
    }
}
