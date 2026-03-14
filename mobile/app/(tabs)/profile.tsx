import { View, Text, TouchableOpacity, StyleSheet, ScrollView } from 'react-native'
import { router } from 'expo-router'

export default function ProfileScreen() {
  // TODO: fetch user profile from store
  const user = { name: 'Alex', email: 'alex@example.com' }

  return (
    <ScrollView style={styles.container}>
      <View style={styles.hero}>
        <View style={styles.avatar}>
          <Text style={styles.avatarText}>{user.name[0].toUpperCase()}</Text>
        </View>
        <Text style={styles.name}>{user.name}</Text>
        <Text style={styles.email}>{user.email}</Text>
      </View>

      <View style={styles.section}>
        <TouchableOpacity style={styles.row} onPress={() => router.push('/pet/new')}>
          <Text style={styles.rowText}>🐾 Add Pet</Text>
        </TouchableOpacity>
        <TouchableOpacity style={styles.row}>
          <Text style={styles.rowText}>⚙️ Settings</Text>
        </TouchableOpacity>
        <TouchableOpacity style={[styles.row, styles.danger]}>
          <Text style={[styles.rowText, { color: '#ef4444' }]}>🚪 Sign Out</Text>
        </TouchableOpacity>
      </View>
    </ScrollView>
  )
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#fafafa' },
  hero:      { alignItems: 'center', paddingVertical: 32 },
  avatar:    { width: 80, height: 80, borderRadius: 40, backgroundColor: '#F97316', alignItems: 'center', justifyContent: 'center', marginBottom: 12 },
  avatarText:{ color: '#fff', fontSize: 32, fontWeight: 'bold' },
  name:      { fontSize: 22, fontWeight: 'bold' },
  email:     { color: '#9ca3af', marginTop: 4 },
  section:   { marginHorizontal: 16, backgroundColor: '#fff', borderRadius: 16, overflow: 'hidden' },
  row:       { padding: 16, borderBottomWidth: 1, borderColor: '#f3f4f6' },
  rowText:   { fontSize: 16 },
  danger:    { borderBottomWidth: 0 },
})

