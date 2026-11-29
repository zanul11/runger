<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'username', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_MARSHAL = 'marshal';

    /** Petugas pengambilan racepack: hanya mode racepack di scanner. */
    public const ROLE_RACEPACK = 'racepack';

    /** Panitia biasa: di GTR Crew hanya Persiapan & Roster — sebagai koordinator boleh mengisi petugas (tanpa scan & data peserta). */
    public const ROLE_PANITIA = 'panitia';

    /** Bendahara: di GTR Crew hanya Pengeluaran (input nominal, PIC, keterangan & kwitansi) + Roster. */
    public const ROLE_BENDAHARA = 'bendahara';

    /** Petugas drop bag race day: scan BIB → catat / lihat nomor drop bag peserta. */
    public const ROLE_DROPBAG = 'dropbag';

    /** Role yang boleh login ke aplikasi GTR Crew (/crew). */
    public const CREW_ROLES = [self::ROLE_ADMIN, self::ROLE_MARSHAL, self::ROLE_RACEPACK, self::ROLE_PANITIA, self::ROLE_BENDAHARA, self::ROLE_DROPBAG];

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isMarshal(): bool
    {
        return $this->role === self::ROLE_MARSHAL;
    }

    public function isRacepackStaff(): bool
    {
        return $this->role === self::ROLE_RACEPACK;
    }

    public function isPanitia(): bool
    {
        return $this->role === self::ROLE_PANITIA;
    }

    public function isBendahara(): bool
    {
        return $this->role === self::ROLE_BENDAHARA;
    }

    public function isDropbag(): bool
    {
        return $this->role === self::ROLE_DROPBAG;
    }

    /** Filament admin panel hanya untuk role admin. */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin();
    }

    /** Penugasan pos timing untuk marshal (lihat App\Models\GtrTimingPointAssignment). */
    public function timingPointAssignments(): HasMany
    {
        return $this->hasMany(GtrTimingPointAssignment::class);
    }

    /** Racepack yang diserahkan petugas ini (gtr_registrations.racepack_collected_by). */
    public function racepackCheckins(): HasMany
    {
        return $this->hasMany(GtrRegistration::class, 'racepack_collected_by');
    }

    /** Penugasan aktif marshal (maks. satu per event). */
    public function activeAssignment(?int $eventId = null): ?GtrTimingPointAssignment
    {
        return $this->timingPointAssignments()
            ->where('is_active', true)
            ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
            ->latest('assigned_at')
            ->first();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
