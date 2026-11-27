<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Notification;

/**
 * Sends the module's staff notifications (port): one registered notification ({@see Notification}) to one user
 * account, by the channels the user chose (by e-mail, in the application, or both) and the notification's rules
 * (mandatory, the module's live mail switch). The letter is queued, not sent while the request runs.
 *
 * It writes on the module's database connection: inside {@see \SchoolOs\ModuleApi\Data\Database::transaction()} the
 * queued letter is part of the transaction (an outbox): it goes only if the transaction commits.
 */
interface StaffNotifier
{
    /**
     * Notifies a user account (an inactive one or one without an address gets no e-mail). True if it reached the user
     * on at least one channel (or the test address).
     *
     * @throws \LogicException the module registered no such notification
     */
    public function notify(string $code, string $event, int $accountId, Letter $letter): bool;

    /**
     * Notifies the address of a notification that goes to a setting's address ({@see Notification::$addressSetting}):
     * an account's address by the account's channels, any other address by e-mail. False if the setting is empty or
     * nothing went.
     *
     * @throws \LogicException the module registered no such notification, or it goes to no setting's address
     */
    public function notifyAddressee(string $code, string $event, Letter $letter): bool;

    /**
     * Sends a sample of the notification to the test address of the module's live mail switch (live too: the organiser
     * checks the text before the letters go out). The test address, or '' if there is none or the letter did not go.
     *
     * @throws \LogicException the module registered no such notification
     */
    public function toTestAddress(string $code, string $event, Letter $letter): string;

    /**
     * Switches on, by e-mail, every notification of the code the account may choose and has not set yet (its own choices
     * stay), e.g. when the account gets a role of the module that the notifications are about.
     */
    public function subscribe(string $code, int $accountId): void;
}
