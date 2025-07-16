<?php

Schedule::command('blockchain:process-networks')->everyMinute();
Schedule::command('app:confirm-deposits')->everyMinute();
Schedule::command('webhook:process')->everyMinute();
