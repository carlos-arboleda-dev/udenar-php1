from django.urls import path
from . import views

urlpatterns = [
    # ── Clientes ──────────────────────────────────────
    path('clientes/',      views.clientes_list,   name='clientes-list'),
    path('clientes/<int:pk>/', views.cliente_detail, name='cliente-detail'),

    # ── Viajes ────────────────────────────────────────
    path('viajes/',        views.viajes_list,     name='viajes-list'),
    path('viajes/<int:pk>/', views.viaje_detail,  name='viaje-detail'),

    # ── Estadísticas ──────────────────────────────────
    path('estadisticas/',  views.estadisticas,    name='estadisticas'),
]