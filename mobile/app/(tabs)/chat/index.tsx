import { View, Text, FlatList, TouchableOpacity, StyleSheet } from 'react-native'
import { router } from 'expo-router'

export default function ChatListScreen() {
  // TODO: fetch conversations
  const conversations: any[] = []

  if (conversations.length === 0) {
    return (
      <View style={styles.empty}>
        <Text style={styles.emoji}>💬</Text>
        <Text style={styles.title}>No chats yet</Text>
        <Text style={styles.sub}>Match with a pet to start chatting!</Text>
      </View>
    )
  }

  return (
    <View style={styles.container}>
      <Text style={styles.header}>Chats</Text>
      <FlatList
        data={conversations}
        keyExtractor={item => item.id}
        renderItem={({ item }) => (
          <TouchableOpacity style={styles.row} onPress={() => router.push(`/(tabs)/chat/${item.id}`)}>
            <Text style={styles.name}>{item.pet_name ?? 'Unknown Pet'}</Text>
            <Text style={styles.last} numberOfLines={1}>{item.last_message ?? 'No messages yet'}</Text>
          </TouchableOpacity>
        )}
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
  row:       { backgroundColor: '#fff', padding: 16, borderBottomWidth: 1, borderColor: '#f3f4f6' },
  name:      { fontSize: 16, fontWeight: '600' },
  last:      { color: '#9ca3af', marginTop: 2, fontSize: 13 },
})

