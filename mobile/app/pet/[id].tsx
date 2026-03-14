import { View, Text, Image, TouchableOpacity, StyleSheet, ScrollView } from 'react-native'
import { useLocalSearchParams, router } from 'expo-router'

export default function PetDetailScreen() {
  const { id } = useLocalSearchParams<{ id: string }>()

  // TODO: fetch pet by id
  const pet = {
    id,
    name: 'Buddy',
    species: 'dog',
    breed: 'Labrador',
    age_months: 24,
    gender: 'male',
    description: 'Friendly and playful!',
    photo_url: null as string | null,
  }

  return (
    <ScrollView style={styles.container}>
      <View style={styles.photoBox}>
        {pet.photo_url
          ? <Image source={{ uri: pet.photo_url }} style={styles.photo} />
          : <Text style={styles.photoEmoji}>🐶</Text>}
      </View>

      <View style={styles.info}>
        <Text style={styles.name}>{pet.name}</Text>
        <Text style={styles.meta}>{pet.breed} · {pet.species} · {pet.gender}</Text>
        <Text style={styles.age}>{Math.floor(pet.age_months / 12)} y {pet.age_months % 12} m</Text>
        {pet.description && <Text style={styles.desc}>{pet.description}</Text>}
      </View>

      <TouchableOpacity style={styles.button} onPress={() => router.back()}>
        <Text style={styles.buttonText}>Back</Text>
      </TouchableOpacity>
    </ScrollView>
  )
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#fafafa' },
  photoBox:  { height: 280, backgroundColor: '#fde8d8', alignItems: 'center', justifyContent: 'center' },
  photo:     { width: '100%', height: 280 },
  photoEmoji:{ fontSize: 96 },
  info:      { padding: 24 },
  name:      { fontSize: 28, fontWeight: 'bold' },
  meta:      { color: '#6b7280', marginTop: 4, textTransform: 'capitalize' },
  age:       { color: '#F97316', marginTop: 4, fontWeight: '500' },
  desc:      { marginTop: 12, color: '#374151', lineHeight: 22 },
  button:    { margin: 24, backgroundColor: '#F97316', borderRadius: 12, padding: 16, alignItems: 'center' },
  buttonText:{ color: '#fff', fontWeight: '600', fontSize: 16 },
})

