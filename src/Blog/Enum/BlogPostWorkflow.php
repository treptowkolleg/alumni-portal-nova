<?php

namespace App\Blog\Enum;

enum BlogPostWorkflow: string
{

    case DRAFT = 'draft';
    case REVIEWED = 'reviewed';
    case PUBLISHED = 'published';
    case DEFERRED = 'deferred';

}