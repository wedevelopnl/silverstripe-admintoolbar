<?php

declare(strict_types=1);

namespace WeDevelop\AdminToolbar\Menu;

use SilverStripe\Control\Controller;
use SilverStripe\Control\Director;
use SilverStripe\Security\Member;
use SilverStripe\Security\Security;
use WeDevelop\AdminToolbar\Model\Menu;

class UserMenu extends Menu
{
    private static string $title = 'User';

    private static string $icon = 'font-icon-torso';

    private static string $placement = self::PLACEMENT_END;

    public function getMember(): Member
    {
        return $this->getContext()->member;
    }

    public function getLogoutLink(): string
    {
        // Path only: a reading-mode query (?stage=Stage) would send the logged-out visitor back to the login form.
        $backURL = Controller::join_links(Director::baseURL(), $this->getContext()->request->getURL());

        return Controller::join_links(Security::logout_url(), '?' . http_build_query(['BackURL' => $backURL]));
    }
}
