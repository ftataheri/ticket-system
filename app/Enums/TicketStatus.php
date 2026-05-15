<?php

namespace App\Enums;

enum TicketStatus: string
{
    case PENDING = 'pending';

    case UNDER_REVIEW_LEVEL_1 = 'under_review_level_1';

    case APPROVED_BY_LEVEL_1 = 'approved_by_level_1';

    case REJECTED_BY_LEVEL_1 = 'rejected_by_level_1';

    // case UNDER_REVIEW_LEVEL_2 = 'under_review_level_2';

    case APPROVED_BY_LEVEL_2 = 'approved_by_level_2';

    case REJECTED_BY_LEVEL_2 = 'rejected_by_level_2';

}
