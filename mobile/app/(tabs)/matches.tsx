import { View, Text, FlatList, StyleSheet } from 'react-native'
import PetCard from '@/components/PetCard'

export default function MatchesScreen() {
  // TODO: fetch matches
  const matches: any[] = []

  if (matches.length === 0) {
    return (
      <View style={styles.empty}>
        <Text style={styles.emoji}>💞</Text>
        <Text style={styles.title}>No matches yet</Text>
        <Text style={styles.sub}>Keep swiping to find your pet's soulmate!</Text>
      </View>
    )
  }

  return (
    <View style={styles.container}>
      <Text style={styles.header}>Matches</Text>
      <FlatList
        data={matches}
        keyExtractor={item => item.id}
        renderItem={({ item }) => <PetCard pet={item} />}
        contentContainerStyle={{ gap: 12, padding: 16 }}
      />
    </View>
  )
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#fafafa' },
  header:    { fontSize: 22, fontWeight: 'bold', padding: 16 },
  empty:     { flex: 1, alignItems: 'center', justifyContent: 'center' },
  emoji:     { fontSize: 64, marginBottom: 16 },
  title:     { fontSize: 20, fontWeight: 'bold' },
  sub:       { color: '#9ca3af', marginTop: 8, textAlign: 'center', paddingHorizontal: 32 },
})

