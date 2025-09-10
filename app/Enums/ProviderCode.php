<?php

namespace App\Enums;

enum ProviderCode: string
{
    case NEWSAPI_AI = 'newsapi_ai';
    case NEWSAPI_ORG = 'newsapi_org';
    case NY_TIMES = 'nytimes';
}
