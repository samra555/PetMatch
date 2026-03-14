import { useState } from 'react'
import { View, Text, FlatList, TextInput, TouchableOpacity, StyleSheet, KeyboardAvoidingView, Platform } from 'react-native'
import { useLocalSearchParams } from 'expo-router'
import ChatBubble from '@/components/ChatBubble'

export default function ChatScreen() {
  const { id } = useLocalSearchParams<{ id: string }>()
  const [text, setText] = useState('')

  // TODO: fetch messages for conversation id
  const messages: any[] = []

  const handleSend = () => {
    if (!text.trim()) return
    // TODO: send message via API
    setText('')
  }

  return (
    <KeyboardAvoidingView style={styles.container} behavior={Platform.OS === 'ios' ? 'padding' : undefined}>
      <FlatList
        data={messages}
        keyExtractor={item => item.id}
        renderItem={({ item }) => <ChatBubble message={item} />}
        contentContainerStyle={{ padding: 16, gap: 8, flexGrow: 1 }}
        inverted
        ListEmptyComponent={<Text style={styles.empty}>Say hello! 👋</Text>}
      />
      <View style={styles.inputRow}>
        <TextInput
          style={styles.input}
          placeholder="Type a message..."
          value={text}
          onChangeText={setText}
          multiline
        />
        <TouchableOpacity style={styles.sendBtn} onPress={handleSend}>
          <Text style={styles.sendText}>Send</Text>
        </TouchableOpacity>
      </View>
    </KeyboardAvoidingView>
  )
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#fafafa' },
  empty:     { textAlign: 'center', color: '#9ca3af', marginTop: 32 },
  inputRow:  { flexDirection: 'row', padding: 12, borderTopWidth: 1, borderColor: '#f3f4f6', backgroundColor: '#fff', gap: 8 },
  input:     { flex: 1, backgroundColor: '#f3f4f6', borderRadius: 20, paddingHorizontal: 14, paddingVertical: 8, fontSize: 14 },
  sendBtn:   { backgroundColor: '#F97316', borderRadius: 20, paddingHorizontal: 16, justifyContent: 'center' },
  sendText:  { color: '#fff', fontWeight: '600', fontSize: 14 },
})

