<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Laravel\Boost\Install\Agents\Cursor;
use Laravel\Boost\Install\GuidelineComposer;
use Laravel\Boost\Install\GuidelineConfig;
use Laravel\Boost\Install\GuidelineWriter;
use Laravel\Boost\Install\McpWriter;
use Laravel\Boost\Install\SkillComposer;
use Laravel\Boost\Install\SkillWriter;
use Laravel\Boost\Support\Config;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$config = app(Config::class);
$config->setAgents(['cursor']);
$config->setGuidelines(true);
$config->setMcp(true);
$config->setSail(false);

$guidelineConfig = new GuidelineConfig;
$guidelineConfig->enforceTests = false;
$guidelineConfig->hasAnApi = false;
$guidelineConfig->aiGuidelines = [];
$guidelineConfig->usesSail = false;
$guidelineConfig->hasSkills = true;
$guidelineConfig->hasMcp = true;

app()->instance(GuidelineConfig::class, $guidelineConfig);

$cursor = app(Cursor::class);

$composer = app(GuidelineComposer::class)->config($guidelineConfig);
(new GuidelineWriter($cursor))->write($composer->compose());

$skillsComposer = app(SkillComposer::class)->config($guidelineConfig);
$skills = $skillsComposer->skills();
$installedSkillNames = $skills->keys()->toArray();
(new SkillWriter($cursor))->sync($skills, []);
$config->setSkills($installedSkillNames);

(new McpWriter($cursor))->write(null, null);

echo "Laravel Boost installed for Cursor.\n";
