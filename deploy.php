<?php

namespace Deployer;

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/.kleap-cli/deployer/fishbone.php';

host('development')
    ->setHostname($_ENV['SERVER_PROJECT_HOST'])
    ->setRemoteUser('{{PROJECT_HOST_SSH_USER}}')
    ->setDeployPath('/var/www/html/{{PROJECT_PUBLIC_URL}}');
