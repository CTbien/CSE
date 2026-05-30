<?php

namespace App\Entity;

use App\Repository\ClubRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ClubRepository::class)]
class Club
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 100)]
    private ?string $sport = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $logo = null;

    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $dateCreation = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $president = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'club')]
    private Collection $members;

    /**
     * @var Collection<int, SubGrade>
     */
    #[ORM\OneToMany(targetEntity: SubGrade::class, mappedBy: 'club', orphanRemoval: true)]
    private Collection $subGrades;

    public function __construct()
    {
        $this->members = new ArrayCollection();
        $this->subGrades = new ArrayCollection();
        $this->dateCreation = new \DateTime();
    }

    public function __toString(): string
    {
        return $this->name ?? '';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getSport(): ?string
    {
        return $this->sport;
    }

    public function setSport(string $sport): static
    {
        $this->sport = $sport;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(?string $logo): static
    {
        $this->logo = $logo;
        return $this;
    }

    public function getDateCreation(): ?\DateTimeInterface
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTimeInterface $dateCreation): static
    {
        $this->dateCreation = $dateCreation;
        return $this;
    }

    public function getPresident(): ?User
    {
        return $this->president;
    }

    public function setPresident(?User $president): static
    {
        $this->president = $president;
        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getMembers(): Collection
    {
        return $this->members;
    }

    public function addMember(User $user): static
    {
        if (!$this->members->contains($user)) {
            $this->members->add($user);
            $user->setClub($this);
        }
        return $this;
    }

    public function removeMember(User $user): static
    {
        if ($this->members->removeElement($user)) {
            if ($user->getClub() === $this) {
                $user->setClub(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, SubGrade>
     */
    public function getSubGrades(): Collection
    {
        return $this->subGrades;
    }

    public function addSubGrade(SubGrade $subGrade): static
    {
        if (!$this->subGrades->contains($subGrade)) {
            $this->subGrades->add($subGrade);
            $subGrade->setClub($this);
        }

        return $this;
    }

    public function removeSubGrade(SubGrade $subGrade): static
    {
        if ($this->subGrades->removeElement($subGrade)) {
            // set the owning side to null (unless already changed)
            if ($subGrade->getClub() === $this) {
                $subGrade->setClub(null);
            }
        }

        return $this;
    }
}
