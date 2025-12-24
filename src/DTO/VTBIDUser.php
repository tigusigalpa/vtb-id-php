<?php

namespace Tigusigalpa\VTBID\DTO;

class VTBIDUser
{
    public ?string $sub = null;
    public ?string $name = null;
    public ?string $surname = null;
    public ?string $patronymic = null;
    public ?string $gender = null;
    public ?string $birthdate = null;
    public ?string $mainMobilePhone = null;
    public ?string $email = null;
    public ?bool $emailVerified = null;
    public ?bool $phoneNumberVerified = null;
    public ?string $inn = null;
    public ?string $snils = null;
    
    protected array $rawData;

    public function __construct(array $data)
    {
        $this->rawData = $data;
        
        $this->sub = $data['sub'] ?? null;
        $this->name = $data['name'] ?? null;
        $this->surname = $data['surname'] ?? null;
        $this->patronymic = $data['patronymic'] ?? null;
        $this->gender = $data['gender'] ?? null;
        $this->birthdate = $data['birthdate'] ?? null;
        $this->mainMobilePhone = $data['mainMobilePhone'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->emailVerified = $data['email_verified'] ?? null;
        $this->phoneNumberVerified = $data['phone_number_verified'] ?? null;
        $this->inn = $data['inn'] ?? null;
        $this->snils = $data['snils'] ?? null;
    }

    public function getFullName(): string
    {
        $parts = array_filter([
            $this->surname,
            $this->name,
            $this->patronymic,
        ]);

        return implode(' ', $parts);
    }

    public function toArray(): array
    {
        return [
            'sub' => $this->sub,
            'name' => $this->name,
            'surname' => $this->surname,
            'patronymic' => $this->patronymic,
            'gender' => $this->gender,
            'birthdate' => $this->birthdate,
            'mainMobilePhone' => $this->mainMobilePhone,
            'email' => $this->email,
            'email_verified' => $this->emailVerified,
            'phone_number_verified' => $this->phoneNumberVerified,
            'inn' => $this->inn,
            'snils' => $this->snils,
        ];
    }

    public function getRawData(): array
    {
        return $this->rawData;
    }
}
