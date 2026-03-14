import { View, Text, Image, TouchableOpacity, StyleSheet } from 'react-native'
import { router } from 'expo-router'

interface Pet {
  id: string
  name: string
  breed: string
  species: string
  age_months: number
  photo_url?: string | null
}

interface PetCardProps {
  pet: Pet
}

export default function PetCard({ pet }: PetCardProps) {
  return (
    <TouchableOpacity style={styles.card} onPress={() => router.push(`/pet/${pet.id}`)}>
      <View style={styles.photoBox}>
        {pet.photo_url
          ? <Image source={{ uri: pet.photo_url }} style={styles.photo} />
          : <Text style={styles.emoji}>🐾</Text>}
      </View>
      <View style={styles.info}>
        <Text style={styles.name}>{pet.name}</Text>
        <Text style={styles.meta}>{pet.breed} · {Math.floor(pet.age_months / 12)}y · {pet.species}</Text>
      </View>
    </TouchableOpacity>
  )
}

const styles = StyleSheet.create({
  card:     { flexDirection: 'row', backgroundColor: '#fff', borderRadius: 16, overflow: 'hidden', elevation: 2, shadowColor: '#000', shadowOpacity: 0.07, shadowRadius: 8 },
  photoBox: { width: 80, height: 80, backgroundColor: '#fde8d8', alignItems: 'center', justifyContent: 'center' },
  photo:    { width: 80, height: 80 },
  emoji:    { fontSize: 36 },
  info:     { flex: 1, padding: 12, justifyContent: 'center' },
  name:     { fontSize: 16, fontWeight: '600' },
  meta:     { color: '#9ca3af', fontSize: 13, marginTop: 4, textTransform: 'capitalize' },
})

