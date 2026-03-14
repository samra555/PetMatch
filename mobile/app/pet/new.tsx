import { useState } from 'react'
import { View, Text, TextInput, TouchableOpacity, StyleSheet, ScrollView } from 'react-native'
import { router } from 'expo-router'

export default function NewPetScreen() {
  const [name, setName]     = useState('')
  const [species, setSpecies] = useState('dog')
  const [breed, setBreed]   = useState('')
  const [age, setAge]       = useState('')

  const handleCreate = async () => {
    // TODO: POST /api/v1/pets
    router.back()
  }

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      <Text style={styles.title}>Add New Pet</Text>

      <TextInput style={styles.input} placeholder="Pet name" value={name} onChangeText={setName} />
      <TextInput style={styles.input} placeholder="Species (dog, cat...)" value={species} onChangeText={setSpecies} />
      <TextInput style={styles.input} placeholder="Breed" value={breed} onChangeText={setBreed} />
      <TextInput style={styles.input} placeholder="Age (months)" value={age} onChangeText={setAge} keyboardType="numeric" />

      <TouchableOpacity style={styles.button} onPress={handleCreate}>
        <Text style={styles.buttonText}>Create Pet 🐾</Text>
      </TouchableOpacity>
    </ScrollView>
  )
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#fafafa' },
  content:   { padding: 24, gap: 12 },
  title:     { fontSize: 22, fontWeight: 'bold', marginBottom: 8 },
  input:     { backgroundColor: '#fff', borderWidth: 1, borderColor: '#e5e7eb', borderRadius: 12, padding: 14 },
  button:    { backgroundColor: '#F97316', borderRadius: 12, padding: 16, alignItems: 'center', marginTop: 8 },
  buttonText:{ color: '#fff', fontWeight: '600', fontSize: 16 },
})

