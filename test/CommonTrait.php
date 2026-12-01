<?php

declare(strict_types=1);

namespace DotTest\Mail;

use DotTest\Mail\Fixture\TemporaryDirectory;

use function file_put_contents;
use function mkdir;

trait CommonTrait
{
    /** @var array<string, mixed> */
    protected array $config;
    protected string $temporaryDirectory;

    public function setUp(): void
    {
        $this->createFileSystem();

        $this->config = $this->generateConfig();
    }

    public function tearDown(): void
    {
        TemporaryDirectory::remove($this->temporaryDirectory);
    }

    /**
     * Creates the log directory and two attachment files in a new temporary directory.
     */
    protected function createFileSystem(): void
    {
        $this->temporaryDirectory = TemporaryDirectory::create();

        mkdir($this->temporaryDirectory . '/log');
        mkdir($this->temporaryDirectory . '/data/mail/attachments', 0o777, true);
        file_put_contents($this->temporaryDirectory . '/data/mail/attachments/testPdfAttachment.pdf', 'pdf content');
        file_put_contents($this->temporaryDirectory . '/data/mail/attachments/testXlsAttachment.xls', 'xls content');
    }

    /**
     * @return array<string, mixed>
     */
    public function getConfig(): array
    {
        return $this->config;
    }

    /**
     * @return array<string, mixed>
     */
    private function generateConfig(): array
    {
        return [
            'dot_mail' => [
                'services' => [
                    'default' => [
                        'message_options' => [
                            'from'          => '',
                            'from_name'     => '',
                            'reply_to'      => '',
                            'reply_to_name' => '',
                            'to'            => [],
                            'cc'            => [],
                            'bcc'           => [],
                            'subject'       => '',
                            'body'          => [
                                'content' => '',
                                'charset' => 'utf-8',
                            ],
                            'attachments'   => [
                                'files' => [],
                                'dir'   => [
                                    'iterate'   => false,
                                    'path'      => $this->temporaryDirectory . '/data/mail/attachments',
                                    'recursive' => false,
                                ],
                            ],
                        ],
                        /**
                         * the mail transport to use
                         * can be any class implementing Symfony\Component\Mailer\Transport\TransportInterface
                         *
                         * for standard mail transports, you can use these aliases
                         * - sendmail => Symfony\Component\Mailer\Transport\SendmailTransport
                         * - esmtp     => Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport
                         *
                         * defaults to sendmail
                         **/
                        'transport' => 'esmtp',
                        //options that will be used only if Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport
                        // adapter is used
                        'smtp_options' => [
                            'host'              => 'testHost',
                            'port'              => 587,
                            'connection_config' => [
                                //the smtp authentication identity
                                'username' => 'test',
                                //the smtp authentication credential
                                'password' => 'testPassword',
                                'tls'      => null,
                            ],
                        ],
                    ],
                    'test'    => 'string test',
                ],
                // option to log the SENT emails
                'log' => [
                    'sent' => $this->temporaryDirectory . '/log/mail/sent.log',
                ],
            ],
        ];
    }
}
