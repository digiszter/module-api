<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Notification;

/**
 * Sends the module's letters to an address without a user account (port): one of its registered direct mails
 * ({@see DirectMail}), to the address, or to the module's test address while its live mail switch is off (a kind that
 * follows it). The letter is queued, not sent while the request runs. A staff member is notified with the
 * {@see StaffNotifier} instead, by the channels they chose.
 *
 * It writes on the module's database connection: inside {@see \SchoolOs\ModuleApi\Data\Database::transaction()} the
 * queued letter is part of the transaction (an outbox): it goes only if the transaction commits.
 */
interface DirectMailer
{
    /**
     * Queues the letter: its subject (plain text) and its body template filled with its values ({@see Letter}; the link
     * is not used). `$replyTo` is the address the recipient's answer goes to (empty: the host's). True if it was
     * queued; false if there is nowhere to send it (an invalid address, or the test mode without a test address).
     *
     * @throws \LogicException the module registered no such direct mail
     */
    public function queue(string $kind, string $address, Letter $letter, string $replyTo = ''): bool;

    /**
     * Sends the letter right after the answer of the request (a kiosk's login code, which cannot wait for the queue):
     * the visitor gets the answer first, the letter follows. Outside a transaction only; its mail log shows `$logSubject`
     * instead of the subject when given (a subject with the code in it). True if it will be sent; false if there is
     * nowhere to send it.
     *
     * @throws \LogicException the module registered no such direct mail
     */
    public function send(string $kind, string $address, Letter $letter, string $replyTo = '', string $logSubject = ''): bool;
}
