import { View, Text, StyleSheet } from 'react-native'
import SwipeCard from '@/components/SwipeCard'

export default function DiscoverScreen() {
  // TODO: fetch discover queue
  const pets: any[] = []

  if (pets.length === 0) {
    return (
      <View style={styles.empty}>
        <Text style={styles.emoji}>🐾</Text>
        <Text style={styles.title}>No more pets nearby</Text>
        <Text style={styles.sub}>Check back later!</Text>
      </View>
    )
  }

  return (
    <View style={styles.container}>
      <SwipeCard pet={pets[0]} onSwipe={liked => {}} />
    </View>
  )
}

const styles = StyleSheet.create({
  container: { flex: 1, alignItems: 'center', justifyContent: 'center', backgroundColor: '#fafafa' },
  empty:     { flex: 1, alignItems: 'center', justifyContent: 'center' },
  emoji:     { fontSize: 64, marginBottom: 16 },
  title:     { fontSize: 20, fontWeight: 'bold' },
  sub:       { color: '#9ca3af', marginTop: 8 },
})

