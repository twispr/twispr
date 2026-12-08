<?php

declare(strict_types=1);

namespace Twispr\Production;

final readonly class Deploy
{
    public function __construct(
        public int $number,
        public string $user,
        public Outcome $outcome,
        public string $cause,
        public int $downtime,
        public int $usersAffected,
        public ?int $issue,
        public string $at,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (int) $data['number'],
            (string) $data['user'],
            Outcome::from((string) $data['outcome']),
            (string) $data['cause'],
            (int) $data['downtime'],
            (int) $data['usersAffected'],
            isset($data['issue']) ? (int) $data['issue'] : null,
            (string) $data['at'],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'number' => $this->number,
            'user' => $this->user,
            'outcome' => $this->outcome->value,
            'cause' => $this->cause,
            'downtime' => $this->downtime,
            'usersAffected' => $this->usersAffected,
            'issue' => $this->issue,
            'at' => $this->at,
        ];
    }
}
