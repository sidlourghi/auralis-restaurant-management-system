import 'package:flutter/material.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'package:geolocator/geolocator.dart';
import 'package:geocoding/geocoding.dart';

//GITGUB CODE
class LocationScreen extends StatefulWidget {
  const LocationScreen({super.key});

  @override
  _LocationPickerScreenState createState() => _LocationPickerScreenState();
}

class _LocationPickerScreenState extends State<LocationScreen> {
  // ignore: unused_field
  GoogleMapController? _mapController;
  LatLng? _selectedLocation;
  LatLng? _initialPosition;
  bool _isLoading = true;
  String _addressText = 'Tap on the map to select a location';

  @override
  void initState() {
    super.initState();
    _getCurrentLocation();
  }

  Future<void> _getCurrentLocation() async {
    try {
      LocationPermission permission = await Geolocator.checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await Geolocator.requestPermission();
      }

      if (permission == LocationPermission.deniedForever) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Location permissions are permanently denied'),
          ),
        );
        setState(() => _isLoading = false);
        return;
      }

      Position position = await Geolocator.getCurrentPosition(
        desiredAccuracy: LocationAccuracy.high,
      );

      setState(() {
        _initialPosition = LatLng(position.latitude, position.longitude);
        _selectedLocation = _initialPosition;
        _isLoading = false;
      });

      // Get address for the initial location
      _getAddressFromLatLng(_initialPosition!);
    } catch (e) {
      print('Error getting location: $e');
      setState(() {
        // Fallback to a default location if getting current location fails
        _initialPosition = const LatLng(37.7749, -122.4194); // San Francisco
        _selectedLocation = _initialPosition;
        _isLoading = false;
      });
      // Get address for the fallback location
      _getAddressFromLatLng(_initialPosition!);
    }
  }

  Future<void> _getAddressFromLatLng(LatLng position) async {
    try {
      List<Placemark> placemarks = await placemarkFromCoordinates(
        position.latitude,
        position.longitude,
      );

      if (placemarks.isNotEmpty) {
        Placemark place = placemarks[0];
        setState(() {
          // Format the address with street name emphasis
          _addressText = place.street ?? 'Unknown street';

          // For more detailed address if needed
          // _addressText = '${place.street}, ${place.subLocality}, ${place.locality}, ${place.postalCode}, ${place.country}';
        });
      } else {
        setState(() {
          _addressText = 'No address found';
        });
      }
    } catch (e) {
      print('Error getting address: $e');
      setState(() {
        _addressText = 'Error retrieving address';
      });
    }
  }

  void _onMapTapped(LatLng location) {
    setState(() {
      _selectedLocation = location;
      _addressText = 'Loading address...';
    });
    // Get the address for the tapped location
    _getAddressFromLatLng(location);
  }

  void _confirmLocation() {
    if (_selectedLocation != null) {
      // Return both the location and the address text
      Navigator.pop(context, {
        'location': _selectedLocation,
        'address': _addressText,
      });
    } else {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(const SnackBar(content: Text('Please select a location')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    }

    return Scaffold(
      appBar: AppBar(
        title: const Text('Select Delivery Location'),
        actions: [
          IconButton(
            icon: const Icon(Icons.check),
            onPressed: _confirmLocation,
          ),
        ],
      ),
      body: Stack(
        children: [
          GoogleMap(
            initialCameraPosition: CameraPosition(
              target: _initialPosition!,
              zoom: 15,
            ),
            mapType: MapType.normal,
            onMapCreated: (controller) {
              _mapController = controller;
            },
            onTap: _onMapTapped,
            markers:
                _selectedLocation != null
                    ? {
                      Marker(
                        markerId: const MarkerId('selected_location'),
                        position: _selectedLocation!,
                        infoWindow: InfoWindow(title: _addressText),
                      ),
                    }
                    : {},
          ),
          const Center(
            child: Icon(Icons.location_pin, color: Colors.red, size: 50),
          ),
          // Add an address display panel at the bottom
          Positioned(
            bottom: 0,
            left: 0,
            right: 0,
            child: Container(
              color: Colors.white.withOpacity(0.8),
              padding: const EdgeInsets.all(16),
              child: Text(
                _addressText,
                style: const TextStyle(
                  fontSize: 16,
                  fontWeight: FontWeight.bold,
                ),
                textAlign: TextAlign.center,
              ),
            ),
          ),
        ],
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: _getCurrentLocation,
        child: const Icon(Icons.my_location),
      ),
    );
  }
}

class DeliveryLocationScreen extends StatefulWidget {
  const DeliveryLocationScreen({super.key});

  @override
  _DeliveryLocationScreenState createState() => _DeliveryLocationScreenState();
}

class _DeliveryLocationScreenState extends State<DeliveryLocationScreen> {
  LatLng? _selectedDeliveryLocation;
  String _selectedAddress = 'No location selected';

  Future<void> _pickDeliveryLocation() async {
    final result = await Navigator.push(
      context,
      MaterialPageRoute(builder: (context) => const LocationScreen()),
    );

    if (result != null) {
      setState(() {
        _selectedDeliveryLocation = result['location'];
        _selectedAddress = result['address'];
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Delivery Location')),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            ElevatedButton(
              onPressed: _pickDeliveryLocation,
              child: const Text('Choose Delivery Location'),
            ),
            const SizedBox(height: 20),
            const Text(
              'Deliver To:',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            if (_selectedDeliveryLocation != null)
              Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  children: [
                    Text(
                      _selectedAddress,
                      style: const TextStyle(color: Colors.green, fontSize: 18),
                      textAlign: TextAlign.center,
                    ),
                    const SizedBox(height: 8),
                    Text(
                      'Coordinates: ${_selectedDeliveryLocation!.latitude.toStringAsFixed(6)}, '
                      '${_selectedDeliveryLocation!.longitude.toStringAsFixed(6)}',
                      style: const TextStyle(color: Colors.grey, fontSize: 14),
                      textAlign: TextAlign.center,
                    ),
                  ],
                ),
              )
            else
              const Text(
                'No location selected',
                style: TextStyle(color: Colors.grey),
              ),
          ],
        ),
      ),
    );
  }
}
