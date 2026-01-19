<?php

namespace App\School\Entity;

class IpInfo
{

    private ?string $ip = null;
    private ?string $hostname = null;
    private ?string $city = null;
    private ?string $region = null;
    private ?string $country = null;
    private ?string $loc = null;
    private ?string $org = null;
    private ?string $postal = null;
    private ?string $timezone = null;
    private ?string $readme = null;

    /**
     * @return string|null
     */
    public function getIp(): ?string
    {
        return $this->ip;
    }

    /**
     * @return string|null
     */
    public function getHostname(): ?string
    {
        return $this->hostname;
    }

    /**
     * @return string|null
     */
    public function getCity(): ?string
    {
        return $this->city;
    }

    /**
     * @return string|null
     */
    public function getRegion(): ?string
    {
        return $this->region;
    }

    /**
     * @return string|null
     */
    public function getCountry(): ?string
    {
        return $this->country;
    }

    /**
     * @return string|null
     */
    public function getLoc(): ?string
    {
        return $this->loc;
    }

    /**
     * @return string|null
     */
    public function getOrg(): ?string
    {
        return $this->org;
    }

    /**
     * @return string|null
     */
    public function getPostal(): ?string
    {
        return $this->postal;
    }

    /**
     * @return string|null
     */
    public function getTimezone(): ?string
    {
        return $this->timezone;
    }


}