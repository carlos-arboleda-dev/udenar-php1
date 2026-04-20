from rest_framework.decorators import api_view
from rest_framework.response import Response
from rest_framework import status
from .models import Cliente, Viaje
from .serializers import ClienteSerializer, ViajeSerializer


# ══════════════════════════════════════════════════════
#  CLIENTES
# ══════════════════════════════════════════════════════

@api_view(['GET', 'POST'])
def clientes_list(request):
    """
    GET  /api/clientes/     → lista todos los clientes
    POST /api/clientes/     → crea un cliente nuevo
    """
    if request.method == 'GET':
        clientes = Cliente.objects.all().order_by('id')
        serializer = ClienteSerializer(clientes, many=True)
        return Response(serializer.data)

    elif request.method == 'POST':
        serializer = ClienteSerializer(data=request.data)
        if serializer.is_valid():
            serializer.save()
            return Response(
                {'success': 'Cliente agregado correctamente', 'data': serializer.data},
                status=status.HTTP_201_CREATED
            )
        return Response({'error': serializer.errors}, status=status.HTTP_400_BAD_REQUEST)


@api_view(['GET', 'PUT', 'DELETE'])
def cliente_detail(request, pk):
    """
    GET    /api/clientes/<id>/  → obtiene un cliente
    PUT    /api/clientes/<id>/  → actualiza un cliente
    DELETE /api/clientes/<id>/  → elimina un cliente
    """
    try:
        cliente = Cliente.objects.get(pk=pk)
    except Cliente.DoesNotExist:
        return Response({'error': 'Cliente no encontrado'}, status=status.HTTP_404_NOT_FOUND)

    if request.method == 'GET':
        serializer = ClienteSerializer(cliente)
        return Response(serializer.data)

    elif request.method == 'PUT':
        serializer = ClienteSerializer(cliente, data=request.data, partial=True)
        if serializer.is_valid():
            serializer.save()
            return Response({'success': 'Cliente actualizado correctamente'})
        return Response({'error': serializer.errors}, status=status.HTTP_400_BAD_REQUEST)

    elif request.method == 'DELETE':
        cliente.delete()
        return Response({'success': 'Cliente eliminado correctamente'})


# ══════════════════════════════════════════════════════
#  VIAJES
# ══════════════════════════════════════════════════════

@api_view(['GET', 'POST'])
def viajes_list(request):
    """
    GET  /api/viajes/   → lista todos los viajes
    POST /api/viajes/   → crea un viaje nuevo
    """
    if request.method == 'GET':
        viajes = Viaje.objects.select_related('client').all().order_by('id')
        serializer = ViajeSerializer(viajes, many=True)
        return Response(serializer.data)

    elif request.method == 'POST':
        serializer = ViajeSerializer(data=request.data)
        if serializer.is_valid():
            serializer.save()
            return Response(
                {'success': 'Viaje agregado correctamente', 'data': serializer.data},
                status=status.HTTP_201_CREATED
            )
        return Response({'error': serializer.errors}, status=status.HTTP_400_BAD_REQUEST)


@api_view(['GET', 'PUT', 'DELETE'])
def viaje_detail(request, pk):
    """
    GET    /api/viajes/<id>/  → obtiene un viaje
    PUT    /api/viajes/<id>/  → actualiza un viaje
    DELETE /api/viajes/<id>/  → elimina un viaje
    """
    try:
        viaje = Viaje.objects.select_related('client').get(pk=pk)
    except Viaje.DoesNotExist:
        return Response({'error': 'Viaje no encontrado'}, status=status.HTTP_404_NOT_FOUND)

    if request.method == 'GET':
        serializer = ViajeSerializer(viaje)
        return Response(serializer.data)

    elif request.method == 'PUT':
        serializer = ViajeSerializer(viaje, data=request.data, partial=True)
        if serializer.is_valid():
            serializer.save()
            return Response({'success': 'Viaje actualizado correctamente'})
        return Response({'error': serializer.errors}, status=status.HTTP_400_BAD_REQUEST)

    elif request.method == 'DELETE':
        viaje.delete()
        return Response({'success': 'Viaje eliminado correctamente'})


# ══════════════════════════════════════════════════════
#  ESTADÍSTICAS — endpoint extra útil para el dashboard
# ══════════════════════════════════════════════════════

@api_view(['GET'])
def estadisticas(request):
    """
    GET /api/estadisticas/  → resumen general
    """
    total_clientes = Cliente.objects.count()
    total_viajes   = Viaje.objects.count()
    activos        = Viaje.objects.filter(state='Activo').count()
    pendientes     = Viaje.objects.filter(state='Pendiente').count()
    cancelados     = Viaje.objects.filter(state='Cancelado').count()
    destinos       = Viaje.objects.values('destination').distinct().count()

    return Response({
        'total_clientes': total_clientes,
        'total_viajes':   total_viajes,
        'activos':        activos,
        'pendientes':     pendientes,
        'cancelados':     cancelados,
        'destinos_unicos': destinos,
    })