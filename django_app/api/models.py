from django.db import models

# ── Modelo Cliente ────────────────────────────────────
# Refleja exactamente la tabla 'clientes' que ya existe en MySQL
class Cliente(models.Model):
    id           = models.IntegerField(primary_key=True)
    name         = models.CharField(max_length=100)
    email        = models.EmailField(max_length=100)
    phone_number = models.CharField(max_length=20, blank=True, null=True)
    address      = models.CharField(max_length=200, blank=True, null=True)

    class Meta:
        db_table  = 'clientes'   # usa la tabla existente, no crea una nueva
        managed   = False        # Django NO modifica esta tabla

    def __str__(self):
        return f"{self.id} - {self.name}"


# ── Modelo Viaje ──────────────────────────────────────
# Refleja exactamente la tabla 'viajes' que ya existe en MySQL
class Viaje(models.Model):
    ESTADO_CHOICES = [
        ('Activo',    'Activo'),
        ('Pendiente', 'Pendiente'),
        ('Cancelado', 'Cancelado'),
    ]

    id          = models.IntegerField(primary_key=True)
    client      = models.ForeignKey(
                    Cliente,
                    on_delete=models.CASCADE,
                    db_column='client_id'   # nombre real de la columna en MySQL
                  )
    destination = models.CharField(max_length=150)
    date        = models.DateField()
    price       = models.DecimalField(max_digits=10, decimal_places=2)
    state       = models.CharField(max_length=20, choices=ESTADO_CHOICES, default='Pendiente')

    class Meta:
        db_table = 'viajes'   # usa la tabla existente
        managed  = False      # Django NO modifica esta tabla

    def __str__(self):
        return f"{self.id} - {self.destination}"