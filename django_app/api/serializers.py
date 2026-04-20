from rest_framework import serializers
from .models import Cliente, Viaje


class ClienteSerializer(serializers.ModelSerializer):
    class Meta:
        model  = Cliente
        fields = ['id', 'name', 'email', 'phone_number', 'address']


class ViajeSerializer(serializers.ModelSerializer):
    # Campo extra para mostrar el nombre del cliente en las respuestas
    cliente_nombre = serializers.CharField(source='client.name', read_only=True)

    class Meta:
        model  = Viaje
        fields = ['id', 'client_id', 'cliente_nombre', 'destination', 'date', 'price', 'state']