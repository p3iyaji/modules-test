<?php

namespace Modules\Library\Enums;

enum Category: string
{
    case FICTION = 'Fiction';
    case NON_FICTION = 'Non-Fiction';
    case SCIENCE = 'Science';
    case HISTORY = 'History';
    case BIOGRAPHY = 'Biography';
    case CHILDREN = 'Children';
    case HORROR = 'Horror';
}
