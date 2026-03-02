<?php

use Laravel\Prompts\Box;
use Laravel\Prompts\Prompt;

use function Laravel\Prompts\box;

it('renders a box with a message', function () {
    Prompt::fake();

    box('Hello, World!');

    Prompt::assertOutputContains('Hello, World!');
});

it('renders a box with a title', function () {
    Prompt::fake();

    box('Some content', title: 'My Title');

    Prompt::assertOutputContains('My Title');
    Prompt::assertOutputContains('Some content');
});

it('renders a box with a footer', function () {
    Prompt::fake();

    box('Some content', footer: 'Footer text');

    Prompt::assertOutputContains('Footer text');
    Prompt::assertStrippedOutputContains('├');
});

it('renders a box with info', function () {
    Prompt::fake();

    box('Some content', info: 'v1.0');

    Prompt::assertOutputContains('v1.0');
});

it('renders a box with border characters', function () {
    Prompt::fake();

    box('Content');

    $output = Prompt::content();

    expect($output)->toContain('┌')
        ->and($output)->toContain('┐')
        ->and($output)->toContain('└')
        ->and($output)->toContain('│')
        ->and($output)->toContain('─');
});

it('renders a multi-line message', function () {
    Prompt::fake();

    box("Line one\nLine two\nLine three");

    Prompt::assertOutputContains('Line one');
    Prompt::assertOutputContains('Line two');
    Prompt::assertOutputContains('Line three');
});

it('renders a box with color', function () {
    Prompt::fake();

    box('Colored content', color: 'green');

    Prompt::assertOutputContains('Colored content');
    Prompt::assertStrippedOutputContains('┌');
});

it('renders an empty message', function () {
    Prompt::fake();

    box('');

    $output = Prompt::content();

    expect($output)->toContain('┌')
        ->and($output)->toContain('└');
});

it('renders a complete box structure', function () {
    Prompt::fake();

    box(
        message: "First line\nSecond line",
        title: 'Title',
        footer: 'Footer',
        color: 'green',
        info: 'info',
    );

    Prompt::assertStrippedOutputContains('┌ Title');
    Prompt::assertStrippedOutputContains('│ First line');
    Prompt::assertStrippedOutputContains('│ Second line');
    Prompt::assertStrippedOutputContains('├');
    Prompt::assertStrippedOutputContains('│ Footer');
    Prompt::assertStrippedOutputContains('info ┘');
});

it('returns true from value()', function () {
    Prompt::fake();

    $box = new Box('Test');

    expect($box->value())->toBeTrue();
});

it('sets state to submit after prompt()', function () {
    Prompt::fake();

    $box = new Box('Test');
    $box->prompt();

    expect($box->state)->toBe('submit');
});
